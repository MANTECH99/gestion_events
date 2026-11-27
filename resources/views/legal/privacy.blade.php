@extends('layouts.app', [
    'title' => 'Politique de confidentialité',
    'description' => "Politique de confidentialité de Billeterie Express : données collectées, finalités, paiements Wave et Orange Money, droits des utilisateurs et contact.",
])

@section('content')
    <section class="relative overflow-hidden bg-ink-950">
        <div class="relative mx-auto w-full max-w-7xl px-4 pb-16 pt-[86px] sm:px-6 lg:px-8">
            <div class="mx-auto max-w-[760px]">

                <span class="inline-flex items-center gap-2.5 rounded-full bg-orange-400/15 py-1.5 pl-4 pr-5 text-[13px] font-medium leading-5 text-orange-400">
                    @icon('shield', 'h-4 w-4 shrink-0')
                    Vos données, vos droits
                </span>

                <h1 class="mt-4 text-[2rem] font-extrabold leading-[1.05] tracking-tight text-white sm:text-[2.5rem]">
                    Politique de <span class="text-orange-400">confidentialité</span>
                </h1>

                <p class="mt-4 text-[15px] leading-relaxed text-white/70">
                    Dernière mise à jour : 27 novembre 2026. La présente politique décrit quelles
                    informations <strong class="text-white/90">Billeterie Express</strong> collecte, pourquoi,
                    et quels droits vous avez sur vos données personnelles.
                </p>

                <div class="mt-10 space-y-8">

                    {{-- 1 --}}
                    <article class="rounded-2xl border border-white/10 bg-white/[.03] p-5 sm:p-6">
                        <h2 class="text-base font-extrabold text-white sm:text-lg">1. Responsable du traitement</h2>
                        <p class="mt-3 text-[15px] leading-relaxed text-white/70">
                            Le responsable du traitement des données collectées sur
                            <strong class="text-white/90">billeteriexpress.com</strong> et dans l'application
                            Billeterie Express est l'éditeur du service Billeterie Express, basé au Sénégal.
                        </p>
                        <p class="mt-3 text-[15px] leading-relaxed text-white/70">
                            Pour toute question relative à vos données personnelles :
                            <a href="mailto:contact@billeterie-express.sn" class="font-semibold text-orange-400 underline-offset-2 hover:underline">contact@billeterie-express.sn</a>
                        </p>
                    </article>

                    {{-- 2 --}}
                    <article class="rounded-2xl border border-white/10 bg-white/[.03] p-5 sm:p-6">
                        <h2 class="text-base font-extrabold text-white sm:text-lg">2. Données que nous collectons</h2>
                        <p class="mt-3 text-[15px] leading-relaxed text-white/70">
                            Nous collectons uniquement les données nécessaires au fonctionnement du service :
                        </p>
                        <ul class="mt-3 space-y-2 text-[15px] leading-relaxed text-white/70">
                            <li class="flex gap-2.5"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-orange-400"></span>
                                <span><strong class="text-white/90">Compte :</strong> nom, prénom, nom d'utilisateur, adresse e-mail, numéro de téléphone, mot de passe (chiffré).</span>
                            </li>
                            <li class="flex gap-2.5"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-orange-400"></span>
                                <span><strong class="text-white/90">Réservations :</strong> numéro de téléphone de l'acheteur, ville et adresse de facturation le cas échéant.</span>
                            </li>
                            <li class="flex gap-2.5"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-orange-400"></span>
                                <span><strong class="text-white/90">Avis :</strong> votre note et votre commentaire, ainsi que le nom affiché publiquement.</span>
                            </li>
                            <li class="flex gap-2.5"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-orange-400"></span>
                                <span><strong class="text-white/90">Techniques :</strong> adresse IP, journaux de connexion et données de navigation (cookies et stockage local du service worker).</span>
                            </li>
                        </ul>
                        <p class="mt-3 text-[15px] leading-relaxed text-white/70">
                            Nous ne collectons <strong class="text-white/90">aucune donnée bancaire</strong> :
                            les paiements sont traités par nos prestataires (voir section 4).
                        </p>
                    </article>

                    {{-- 3 --}}
                    <article class="rounded-2xl border border-white/10 bg-white/[.03] p-5 sm:p-6">
                        <h2 class="text-base font-extrabold text-white sm:text-lg">3. Finalités du traitement</h2>
                        <p class="mt-3 text-[15px] leading-relaxed text-white/70">Vos données sont utilisées pour :</p>
                        <ul class="mt-3 space-y-2 text-[15px] leading-relaxed text-white/70">
                            <li class="flex gap-2.5"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-orange-400"></span>
                                <span>créer et gérer votre compte ;</span>
                            </li>
                            <li class="flex gap-2.5"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-orange-400"></span>
                                <span>traiter vos réservations et vous délivrer vos billets ;</span>
                            </li>
                            <li class="flex gap-2.5"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-orange-400"></span>
                                <span>assurer le paiement et la validation des billets à l'entrée (QR code) ;</span>
                            </li>
                            <li class="flex gap-2.5"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-orange-400"></span>
                                <span>vous informer de l'évolution de vos réservations (e-mail, notifications) ;</span>
                            </li>
                            <li class="flex gap-2.5"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-orange-400"></span>
                                <span>lutter contre la fraude et sécuriser le service ;</span>
                            </li>
                            <li class="flex gap-2.5"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-orange-400"></span>
                                <span>améliorer l'expérience utilisateur et assurer le support client.</span>
                            </li>
                        </ul>
                        <p class="mt-3 text-[15px] leading-relaxed text-white/70">
                            La base juridique de ces traitements est l'exécution du contrat de réservation
                            et votre consentement.
                        </p>
                    </article>

                    {{-- 4 --}}
                    <article class="rounded-2xl border border-white/10 bg-white/[.03] p-5 sm:p-6">
                        <h2 class="text-base font-extrabold text-white sm:text-lg">4. Paiements : Wave, Orange Money et DexPay</h2>
                        <p class="mt-3 text-[15px] leading-relaxed text-white/70">
                            Les paiements sont traités par <strong class="text-white/90">DexPay</strong>
                            (dexpay.africa), qui assure l'encaissement via <strong class="text-white/90">Wave</strong>
                            et <strong class="text-white/90">Orange Money</strong>.
                        </p>
                        <p class="mt-3 text-[15px] leading-relaxed text-white/70">
                            Vos identifiants de paiement (code secret Wave ou Orange Money) sont saisis
                            <strong class="text-white/90">directement auprès de votre opérateur</strong> et ne
                            transitent jamais par nos serveurs. Billeterie Express ne stocke aucune donnée
                            de carte bancaire ni aucun code de paiement.
                        </p>
                        <p class="mt-3 text-[15px] leading-relaxed text-white/70">
                            DexPay agit en qualité de sous-traitant et applique sa propre politique de
                            confidentialité : <a href="https://docs.dexpay.africa" target="_blank" rel="noopener noreferrer" class="font-semibold text-orange-400 underline-offset-2 hover:underline">docs.dexpay.africa</a>
                        </p>
                    </article>

                    {{-- 5 --}}
                    <article class="rounded-2xl border border-white/10 bg-white/[.03] p-5 sm:p-6">
                        <h2 class="text-base font-extrabold text-white sm:text-lg">5. Destinataires des données</h2>
                        <p class="mt-3 text-[15px] leading-relaxed text-white/70">
                            Vos données sont accessibles uniquement aux personnes autorisées :
                        </p>
                        <ul class="mt-3 space-y-2 text-[15px] leading-relaxed text-white/70">
                            <li class="flex gap-2.5"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-orange-400"></span>
                                <span>l'équipe Billeterie Express ;</span>
                            </li>
                            <li class="flex gap-2.5"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-orange-400"></span>
                                <span><strong class="text-white/90">L'organisateur de l'événement</strong> que vous réservez : il voit les informations strictement nécessaires à l'organisation (nom, billet, statut de paiement) — jamais vos données de paiement ;</span>
                            </li>
                            <li class="flex gap-2.5"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-orange-400"></span>
                                <span>nos prestataires techniques (hébergement, e-mail, paiement) liés par des engagements de confidentialité.</span>
                            </li>
                        </ul>
                        <p class="mt-3 text-[15px] leading-relaxed text-white/70">
                            <strong class="text-white/90">Nous ne vendons jamais vos données personnelles</strong>
                            à des tiers.
                        </p>
                    </article>

                    {{-- 6 --}}
                    <article class="rounded-2xl border border-white/10 bg-white/[.03] p-5 sm:p-6">
                        <h2 class="text-base font-extrabold text-white sm:text-lg">6. Durée de conservation</h2>
                        <ul class="mt-3 space-y-2 text-[15px] leading-relaxed text-white/70">
                            <li class="flex gap-2.5"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-orange-400"></span>
                                <span><strong class="text-white/90">Compte :</strong> conservé tant que votre compte est actif, puis supprimé ou anonymisé après 3 ans d'inactivité.</span>
                            </li>
                            <li class="flex gap-2.5"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-orange-400"></span>
                                <span><strong class="text-white/90">Réservations et billets :</strong> conservés le temps nécessaire à la comptabilité et aux obligations légales (10 ans au titre des règles comptables).</span>
                            </li>
                            <li class="flex gap-2.5"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-orange-400"></span>
                                <span><strong class="text-white/90">Journaux techniques :</strong> conservés pour une durée limitée, à des fins de sécurité.</span>
                            </li>
                        </ul>
                    </article>

                    {{-- 7 --}}
                    <article class="rounded-2xl border border-white/10 bg-white/[.03] p-5 sm:p-6">
                        <h2 class="text-base font-extrabold text-white sm:text-lg">7. Vos droits</h2>
                        <p class="mt-3 text-[15px] leading-relaxed text-white/70">
                            Conformément à la réglementation applicable (notamment la loi sénégalaise
                            sur la protection des données à caractère personnel et le RGPD pour les
                            résidents européens), vous disposez des droits suivants :
                        </p>
                        <ul class="mt-3 space-y-2 text-[15px] leading-relaxed text-white/70">
                            <li class="flex gap-2.5"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-orange-400"></span>
                                <span><strong class="text-white/90">Droit d'accès</strong> : obtenir une copie de vos données ;</span>
                            </li>
                            <li class="flex gap-2.5"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-orange-400"></span>
                                <span><strong class="text-white/90">Droit de rectification</strong> : corriger des données inexactes ;</span>
                            </li>
                            <li class="flex gap-2.5"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-orange-400"></span>
                                <span><strong class="text-white/90">Droit à l'effacement</strong> : demander la suppression de vos données ;</span>
                            </li>
                            <li class="flex gap-2.5"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-orange-400"></span>
                                <span><strong class="text-white/90">Droit d'opposition et de limitation</strong> ;</span>
                            </li>
                            <li class="flex gap-2.5"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-orange-400"></span>
                                <span><strong class="text-white/90">Droit à la portabilité</strong> : recevoir vos données dans un format structuré.</span>
                            </li>
                        </ul>
                        <p class="mt-3 text-[15px] leading-relaxed text-white/70">
                            Pour exercer ces droits, écrivez-nous à
                            <a href="mailto:contact@billeterie-express.sn" class="font-semibold text-orange-400 underline-offset-2 hover:underline">contact@billeterie-express.sn</a>.
                            Nous répondons dans un délai maximal d'un mois.
                        </p>
                        <p class="mt-3 text-[15px] leading-relaxed text-white/70">
                            Vous pouvez également gérer vos informations depuis votre espace
                            <strong class="text-white/90">Profil</strong> dans l'application.
                        </p>
                    </article>

                    {{-- 8 --}}
                    <article class="rounded-2xl border border-white/10 bg-white/[.03] p-5 sm:p-6">
                        <h2 class="text-base font-extrabold text-white sm:text-lg">8. Cookies et stockage local</h2>
                        <p class="mt-3 text-[15px] leading-relaxed text-white/70">
                            Billeterie Express utilise des cookies strictement nécessaires au
                            fonctionnement du service (session de connexion, sécurité) ainsi qu'un
                            <strong class="text-white/90">service worker</strong> qui stocke localement
                            vos billets afin qu'ils restent accessibles
                            <strong class="text-white/90">hors connexion</strong>.
                        </p>
                        <p class="mt-3 text-[15px] leading-relaxed text-white/70">
                            Aucun cookie publicitaire ni traceur de suivi tiers n'est utilisé.
                        </p>
                    </article>

                    {{-- 9 --}}
                    <article class="rounded-2xl border border-white/10 bg-white/[.03] p-5 sm:p-6">
                        <h2 class="text-base font-extrabold text-white sm:text-lg">9. Sécurité</h2>
                        <p class="mt-3 text-[15px] leading-relaxed text-white/70">
                            Nous mettons en œuvre des mesures techniques et organisationnelles
                            appropriées pour protéger vos données : mots de passe chiffrés,
                            connexions chiffrées (HTTPS), contrôle d'accès et limitation des
                            permissions. Les billets sont signés et vérifiés afin d'éviter toute
                            falsification.
                        </p>
                    </article>

                    {{-- 10 --}}
                    <article class="rounded-2xl border border-white/10 bg-white/[.03] p-5 sm:p-6">
                        <h2 class="text-base font-extrabold text-white sm:text-lg">10. Mineurs</h2>
                        <p class="mt-3 text-[15px] leading-relaxed text-white/70">
                            Le service n'est pas destiné aux moins de 13 ans. Si vous êtes parent
                            ou tuteur et que vous pensez que votre enfant nous a communiqué des
                            données personnelles, contactez-nous pour que nous les supprimions.
                        </p>
                    </article>

                    {{-- 11 --}}
                    <article class="rounded-2xl border border-white/10 bg-white/[.03] p-5 sm:p-6">
                        <h2 class="text-base font-extrabold text-white sm:text-lg">11. Modifications</h2>
                        <p class="mt-3 text-[15px] leading-relaxed text-white/70">
                            Cette politique peut être mise à jour. Toute modification importante
                            vous sera notifiée dans l'application ou par e-mail. La date de dernière
                            figure en haut de cette page.
                        </p>
                    </article>

                    {{-- 12 --}}
                    <article class="rounded-2xl border border-orange-400/30 bg-orange-400/[.06] p-5 sm:p-6">
                        <h2 class="text-base font-extrabold text-white sm:text-lg">12. Nous contacter</h2>
                        <p class="mt-3 text-[15px] leading-relaxed text-white/70">
                            Une question sur vos données personnelles ?
                        </p>
                        <p class="mt-3 text-[15px] leading-relaxed text-white/70">
                            📧 <a href="mailto:contact@billeterie-express.sn" class="font-semibold text-orange-400 underline-offset-2 hover:underline">contact@billeterie-express.sn</a><br>
                            🌐 <a href="https://billeteriexpress.com" class="font-semibold text-orange-400 underline-offset-2 hover:underline">billeteriexpress.com</a>
                        </p>
                    </article>

                </div>

                <p class="mt-8 text-center text-[13px] text-white/40">
                    © {{ date('Y') }} Billeterie Express — Tous droits réservés.
                </p>

            </div>
        </div>
    </section>
@endsection
