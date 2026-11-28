<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    /** Liste des utilisateurs rattachés à l'organisateur. */
    public function index(Request $request): View
    {
        $user = $request->user();

        $users = User::query()
            ->with('organizer')
            ->when(! $user->isAdmin(), fn ($q) => $q->where('organizer_id', $user->id))
            ->when($user->isOrganizer(), fn ($q) => $q->whereIn('role', [User::ROLE_AGENT, User::ROLE_USER, User::ROLE_POS_MANAGER, User::ROLE_TREASURER]))
            ->when($request->filled('role'), fn ($q) => $q->where('role', $request->string('role')->value()))
            ->when($request->filled('q'), fn ($q) => $q->search($request->string('q')->trim()->value()))
            ->orderBy('last_name')
            ->paginate(15)
            ->withQueryString();

        return view('organizer.users.index', [
            'users' => $users,
        ]);
    }

    /** Création d'un point de vente ou d'une trésorière par l'organisateur. */
    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'account_type' => ['required', 'in:point_of_sale,treasurer,pos_manager'],
            'first_name' => ['required', 'string', 'max:60'],
            'last_name' => ['required', 'string', 'max:60'],
            // Non saisi dans le formulaire : un nom d'utilisateur unique est
            // généré automatiquement (colonne NOT NULL UNIQUE). La connexion
            // se fait par e-mail, jamais par ce nom.
            'username' => ['nullable', 'string', 'min:3', 'max:40', 'regex:/^[\pL\pN _-]+$/u', 'unique:users,username'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'phone' => ['nullable', 'string', 'max:30'],
            'point_of_sale' => ['nullable', 'string', 'max:120'],
        ], [], [
            'account_type' => 'type de compte',
            'first_name' => 'prénom',
            'last_name' => 'nom',
            'email' => 'email',
            'password' => 'mot de passe',
            'point_of_sale' => 'point de vente',
        ]);

        $role = match ($data['account_type']) {
            'treasurer' => User::ROLE_TREASURER,
            'pos_manager' => User::ROLE_POS_MANAGER,
            default => User::ROLE_USER,
        };
        unset($data['account_type']);

        $username = $data['username'] ?? null;
        unset($data['username']);

        User::create([
            ...$data,
            'username' => $username ?: $this->uniqueUsername($data['email']),
            'role' => $role,
            'organizer_id' => $user->isAdmin() ? ($request->input('organizer_id') ?: $user->id) : $user->id,
        ]);

        return back()->with('success', match ($role) {
            User::ROLE_TREASURER => 'Trésorière créée. Communiquez-lui votre code de retrait : elle en aura besoin pour effectuer les retraits.',
            User::ROLE_POS_MANAGER => 'Gérant point de vente créé. Il disposera de son tableau de bord et du lien « Point de vente ».',
            default => 'Point de vente créé. Vous pouvez maintenant lui attribuer du stock.',
        });
    }

    /** Nomme (ou retire) un utilisateur comme agent. */
    public function toggleAgent(Request $request, User $target): RedirectResponse
    {
        $this->authorizeTarget($request, $target);

        if ($target->isAdmin()) {
            return back()->with('error', 'Un administrateur ne peut pas être rétrogradé.');
        }

        if ($target->isTreasurer()) {
            return back()->with('error', 'Une trésorière ne peut pas être nommée agent.');
        }

        if ($target->isPosManager()) {
            return back()->with('error', 'Un gérant point de vente ne peut pas être nommé agent.');
        }

        $isAgent = $target->isAgent();

        if ($isAgent) {
            $target->update(['role' => User::ROLE_USER]);
            $message = "{$target->full_name} n'est plus agent.";
        } else {
            $target->update([
                'role' => User::ROLE_AGENT,
                'organizer_id' => $target->organizer_id ?: $request->user()->id,
            ]);
            $message = "{$target->full_name} est désormais agent de contrôle.";
        }

        return back()->with('success', $message);
    }

    public function toggleActive(Request $request, User $target): RedirectResponse
    {
        $this->authorizeTarget($request, $target);

        if ($target->id === $request->user()->id) {
            return back()->with('error', 'Vous ne pouvez pas désactiver votre propre compte.');
        }

        $target->update(['is_active' => ! $target->is_active]);

        return back()->with('success', $target->is_active ? 'Compte réactivé.' : 'Compte désactivé.');
    }

    public function destroy(Request $request, User $target): RedirectResponse
    {
        $this->authorizeTarget($request, $target);

        if ($target->id === $request->user()->id) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        if ($target->posSales()->exists() || $target->stockAllocations()->exists()) {
            return back()->with('error', 'Ce compte possède des ventes : désactivez-le plutôt.');
        }

        $target->delete();

        return back()->with('success', 'Utilisateur supprimé.');
    }

    /**
     * Nom d'utilisateur unique dérivé de l'e-mail (partie avant @), nettoyé
     * pour respecter la regex du champ, avec un suffixe en cas de collision.
     */
    private function uniqueUsername(string $email): string
    {
        $base = Str::slug(Str::before($email, '@'), '-');
        $base = $base !== '' ? $base : 'compte';

        $username = $base;
        $suffix = 1;

        while (User::where('username', $username)->exists()) {
            $suffix++;
            $username = Str::limit($base, 35, '').'-'.$suffix;
        }

        return $username;
    }

    private function authorizeTarget(Request $request, User $target): void
    {
        $user = $request->user();

        abort_if($target->id === $user->id && $target->isAdmin(), 403);

        abort_unless($user->isAdmin() || $target->organizer_id === $user->id, 403);
    }
}
