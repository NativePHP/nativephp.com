<x-layout title="Terms of Service">
    {{-- Hero --}}
    <section
        class="mx-auto mt-10 w-full max-w-3xl md:mt-14"
        aria-labelledby="article-title"
    >
        <header class="relative grid place-items-center text-center">
            {{-- Blurred circle - Decorative --}}
            <div
                class="absolute top-0 right-1/2 -z-30 h-60 w-60 translate-x-1/2 rounded-full blur-[150px] md:w-80 dark:bg-slate-500/50"
                aria-hidden="true"
            ></div>

            {{-- Primary Heading --}}
            <h1
                id="article-title"
                x-init="
                    () => {
                        motion.inView($el, (element) => {
                            motion.animate(
                                $el,
                                {
                                    opacity: [0, 1],
                                    x: [-5, 0],
                                },
                                {
                                    duration: 0.7,
                                    ease: motion.easeOut,
                                },
                            )
                        })
                    }
                "
                class="mt-8 text-3xl font-extrabold will-change-transform sm:text-4xl"
            >
                Terms of Service
            </h1>

            {{-- Date --}}
            <div
                class="inline-flex items-center gap-1.5 pt-4 opacity-60"
                aria-label="Publication date"
            >
                Last updated
                <x-icons.date
                    class="size-5 shrink-0"
                    aria-hidden="true"
                />
                <time
                    datetime="2026-12-04"
                    class="text-sm"
                >
                    December 4, 2026
                </time>
            </div>
        </header>

        {{-- Divider --}}
        <x-divider />

        {{-- Content --}}
        <article
            x-init="
                () => {
                    motion.inView($el, (element) => {
                        motion.animate(
                            $el,
                            {
                                opacity: [0, 1],
                                y: [5, 0],
                            },
                            {
                                duration: 0.7,
                                ease: motion.easeOut,
                            },
                        )
                    })
                }
            "
            class="prose mt-2 max-w-none text-gray-600 will-change-transform dark:text-gray-400 dark:prose-headings:text-white"
            aria-labelledby="article-title"
        >
            <p>
                Please read these Terms of Service ("Terms", "Terms and
                Conditions", "Terms of Use") carefully before using the
                nativephp.com website or the Bifrost build and distribution
                service at bifrost.nativephp.com (together, the "Service",
                "Platform"), both operated by Bifrost Technology, LLC ("us",
                "we", or "our").
            </p>

            <p>
                Everything in these Terms applies to both nativephp.com and
                Bifrost unless a section says it only covers one of them. The
                <a href="#bifrost">Bifrost</a> section below sets out the extra
                terms that apply when you use Bifrost.
            </p>

            <p>
                Your access to and use of the Service is conditional, based on
                your acceptance of and compliance with these Terms. These Terms
                apply to all visitors, users and others who access or use the
                Service.
            </p>

            <p>
                By accessing or using the Service you agree to be bound by these
                Terms. If you disagree with any part of the terms, you may not
                access the Service. You should not create an account and you
                should leave this website.
            </p>

            <h2>Code Of Conduct</h2>
            <ul>
                <li>No illegal activities</li>
                <li>No fraud</li>
                <li>No spam and data mining</li>
                <li>No advertising</li>
                <li>No exploitation</li>
                <li>No impersonation</li>
                <li>No activities related to bots</li>
                <li>No use other than the intended</li>
            </ul>

            <p>
                Any violation to this basic and common sense rules means the
                deletion of your account and associated data.
            </p>

            <p>
                Whether conduct violates our Code of Conduct will be determined
                in our sole discretion.
            </p>

            <h2>Age Restriction</h2>
            <p>
                The platform is available to persons 18 years old or older. If
                you are between 13 and 18 years old, you may still use the
                Platform, but you must have a parent's or guardian's permission.
            </p>

            <p>
                By using the Platform, you confirm that you are least 18 years
                old, or 13 years old with the permission of your parents or
                guardians and that you can provide proof of this permission on
                request.
            </p>

            <p>
                If you are under 13 years old, you may not use our Platform in
                any manner.
            </p>

            <h2>Intellectual Property</h2>
            <p>
                The content on the Platform, including all information,
                software, technology, data, logos, marks, designs, text,
                graphics, pictures, audio and video files, other data or
                copyrightable materials or content, and their selection and
                arrangement, is referred to herein as "NativePHP Content", and
                is and remains the sole property of Bifrost Technology, LLC.
                NativePHP Content, including our trademarks, may not be modified
                by you in any way.
            </p>

            <h2>Account Ownership</h2>

            <p>
                We have the right to request additional information from You to
                determine account ownership.
            </p>

            <p>
                The information that We may request to assist in resolving
                ownership disputes includes, but is not limited to, the
                following:
            </p>
            <ul>
                <li>A copy of Your photo ID</li>
                <li>Your billing information and details</li>
                <li>Certified copies of your tax forms</li>
            </ul>

            <p>
                We reserve the right to determine the account ownership in its
                sole judgment, and the ability to transfer the account to the
                rightful owner, unless otherwise prohibited by law.
            </p>

            <h2 id="bifrost">Bifrost</h2>

            <p>
                Bifrost is a hosted service that builds, signs and distributes
                apps made with NativePHP. It can build Your apps from Your source
                code repository, store and use Your signing credentials, upload
                builds to app stores, deliver over-the-air updates to installed
                apps, provision backend services, and offer AI-assisted features.
                This section applies in addition to the rest of these Terms
                whenever You use Bifrost.
            </p>

            <h3>Teams</h3>
            <p>
                Bifrost accounts belong to teams. Subscriptions, build credits,
                projects and credentials belong to the team, not to an
                individual member. The team owner is responsible for the team's
                subscription and for everyone they invite. Anyone You give an
                owner or admin role can manage the team's projects, credentials
                and builds.
            </p>

            <h3>Your Code, Credentials and Apps</h3>
            <p>
                You keep all rights in Your source code, assets, signing
                credentials and the apps You build with Bifrost ("Your
                Content"). You give us a limited licence to access, copy, store,
                build, sign, package and transmit Your Content only as needed to
                provide Bifrost to You.
            </p>
            <p>You are responsible for:</p>
            <ul>
                <li>
                    having the right to use the code, assets, credentials and
                    accounts You connect to Bifrost;
                </li>
                <li>
                    the apps You build and distribute, including their content,
                    their compliance with law, and any obligations You have to
                    Your own users;
                </li>
                <li>
                    keeping Your Apple Developer, Google Play, GitHub, Laravel
                    Cloud and other third-party accounts in good standing and
                    complying with their terms;
                </li>
                <li>
                    keeping backups of Your source code and signing credentials.
                    Bifrost is not a backup service. If You lose an Android
                    upload key or other credential, we may not be able to
                    recover it for You.
                </li>
            </ul>

            <h3>Acting on Your Behalf</h3>
            <p>
                When You connect a third-party account or upload credentials,
                You authorise us to use them on Your behalf for the actions You
                ask Bifrost to take. Depending on what You set up, this can
                include cloning Your repositories, creating and using signing
                certificates and provisioning profiles, registering test devices
                with Apple, uploading builds to App Store Connect, TestFlight
                and Google Play, publishing over-the-air updates, and creating
                resources in Your Laravel Cloud account.
            </p>
            <p>
                Actions You start through the Bifrost dashboard, its API, its
                MCP server, an automated workflow or an AI agent acting with
                Your access token are treated as actions taken by You.
            </p>
            <p>
                We do not control Apple, Google or any other app store, and we
                do not promise that any build will pass review, be accepted, or
                stay available in a store.
            </p>

            <h3>Over-the-Air Updates</h3>
            <p>
                Over-the-air ("OTA") updates let You change an installed app
                without a new store submission. You are responsible for making
                sure every OTA update You publish complies with the rules of the
                store the app was distributed through, including Apple's and
                Google's rules on downloading and running code. Breaking those
                rules can lead to an app being removed or an account being
                suspended. We are not responsible for that outcome.
            </p>

            <h3>Plans, Build Credits and Limits</h3>
            <p>
                Bifrost subscriptions are billed monthly or yearly in advance
                through our payment provider, Stripe. Each plan includes limits
                on team members, apps and builds per billing period, as shown
                on the pricing page when You subscribe. We may change plans and
                prices for future billing periods with notice.
            </p>
            <ul>
                <li>
                    Builds included with a plan reset each billing period and
                    do not roll over.
                </li>
                <li>
                    Build credits You buy separately, including through
                    automatic top-up, do not expire and carry over between
                    billing periods. They can only be used while Your team has
                    an active subscription.
                </li>
                <li>
                    If You turn on automatic top-up, You authorise us to charge
                    Your saved payment method for the amount You choose
                    whenever Your credits run low. We turn automatic top-up off
                    if a payment fails.
                </li>
                <li>
                    Promotional or complimentary builds we grant may have an
                    expiry date, which we will tell You about when we grant
                    them.
                </li>
            </ul>
            <p>
                A build counts against Your allowance when it starts, whether
                it succeeds or not. We may put reasonable limits on how many
                builds run at once and how long a build can run.
            </p>

            <h3>AI Features</h3>
            <p>
                Some Bifrost features use AI models provided by third parties,
                for example to diagnose failed builds or to generate app code.
                AI output can be wrong or incomplete. Review it before You rely
                on it or ship it. You are responsible for code and changes You
                accept from an AI feature. Our
                <a href="{{ route('privacy-policy') }}#bifrost">Privacy Policy</a>
                explains what data these features send to AI providers.
            </p>

            <h3>Acceptable Use of Bifrost</h3>
            <p>
                In addition to our Code of Conduct, You must not use Bifrost to:
            </p>
            <ul>
                <li>
                    build or distribute malware, spyware, or apps designed to
                    deceive people or harvest their data without consent;
                </li>
                <li>
                    build apps that infringe someone else's intellectual
                    property or that break the law where they are distributed;
                </li>
                <li>
                    use build machines for anything other than building Your
                    apps, such as mining cryptocurrency or running unrelated
                    workloads;
                </li>
                <li>
                    try to access other teams' code, credentials or builds, or
                    probe or attack our infrastructure;
                </li>
                <li>
                    share one subscription across separate organisations to get
                    around plan limits.
                </li>
            </ul>
            <p>
                We may cancel builds, suspend projects or close accounts that
                break these rules.
            </p>

            <h2>Refund Policy</h2>

            <h3>Platform Subscription</h3>
            <p>
                Due to the nature of the Service, no returns are accepted for
                platform subscriptions. Refunds are offered on a case-by-case
                basis at our sole discretion.
            </p>
            <p>
                Subscription renewals are non-refundable. It is Your
                responsibility to cancel Your subscription before the start of
                the next billing cycle if You do not wish to renew. Once a
                renewal has been processed, You will not be entitled to a
                refund for that billing period, in whole or in part, regardless
                of usage.
            </p>

            <h3>Bifrost Subscriptions and Build Credits</h3>
            <p>
                The Platform Subscription terms above also apply to Bifrost
                subscriptions. Build credits, build packs and automatic top-ups
                are non-refundable once purchased, including any that remain
                unused when You cancel. Builds are not refunded because a build
                failed, because a store rejected it, or because of a problem in
                Your code, configuration or credentials. If a build fails
                because of a fault in Bifrost itself, contact
                <a href="mailto:support@nativephp.com">support@nativephp.com</a>
                and we may restore the credit at our discretion.
            </p>

            <h3>Plugin Purchases</h3>
            <p>
                You may request a refund for any third-party Plugin purchase
                within fourteen (14) days of the original purchase date. Refund
                requests must be submitted to
                <a href="mailto:support@nativephp.com">support@nativephp.com</a>.
                After fourteen (14) days, all Plugin sales are final. Refunds
                are processed at our sole discretion and may be declined if the
                Plugin was used in a production application or if the refund
                request is deemed abusive.
            </p>

            <h2>Publicity</h2>
            <p>
                You grant Us the right to include Your company's name and/or
                logo as a customer on our website and other advertising and
                promotional materials. You may retract this right by giving
                written notice to
                <a href="mailto:support@nativephp.com">support@nativephp.com</a>
                .
            </p>

            <p>
                Within thirty business days after such notice, We will remove
                Your company's name from nativephp.com and will no longer
                include the name/logo in any of Our advertising or promotional
                materials.
            </p>

            <h2>Cancellation And Deletion</h2>

            <p>
                If You cancel a paid plan, the cancellation will become
                effective at the end of the then-current billing cycle. When You
                cancel a paid plan, Your account will revert to a free account
                and We may disable access to features available only to paid
                plan users.
            </p>

            <p>You may delete Your account at any time.</p>

            <p>
                Accounts on paid plans will be considered active accounts unless
                You explicitly ask us to delete Your account.
            </p>

            <p>
                If Your account is deleted, Your Content may no longer be
                available and all licenses granted will terminate.
            </p>

            <p>
                We are not responsible for the loss of such content upon
                deletion.
            </p>

            <p>
                We shall not be liable to any party in any way for the inability
                to access Content arising from any cancellation or deletion,
                including any claims of interference with business or
                contractual relations.
            </p>

            <h3>Cancelling or Leaving Bifrost</h3>
            <p>
                When a Bifrost subscription ends, Your team can no longer start
                builds or publish updates, but we keep Your projects,
                credentials, builds and logs so You can pick up where You left
                off if You subscribe again. Apps You already built and
                distributed keep working, but You cannot publish new builds or
                over-the-air updates for them through Bifrost until You
                subscribe again.
            </p>
            <p>
                To have a Bifrost account, team or project and its stored data
                deleted, email
                <a href="mailto:support@nativephp.com">support@nativephp.com</a>
                from the email address on the account. Before You do, download
                anything You want to keep and make sure You have copies of Your
                signing credentials. Once deleted, they cannot be recovered.
            </p>

            <h2>Third-Party Plugins</h2>

            <p>
                The Platform may offer plugins, extensions, or add-ons developed
                by independent third-party developers ("Third-Party Plugins").
                Third-Party Plugins are not developed, maintained, or supported
                by Bifrost Technology, LLC.
            </p>

            <p>
                We make no representations or warranties regarding the quality,
                performance, reliability, security, or compatibility of any
                Third-Party Plugin. Third-Party Plugins are provided "as-is"
                and your use of them is at your own risk.
            </p>

            <p>
                We are not liable for any damages, losses, or issues arising
                from your use of or reliance on any Third-Party Plugin,
                including but not limited to data loss, system failures,
                security vulnerabilities, or incompatibility with your
                applications. The developer of the Third-Party Plugin is solely
                responsible for its functionality, support, and any claims
                arising from its use.
            </p>

            <p>
                Third-party plugin developers are subject to separate
                <a href="/developer-terms">Plugin Developer Terms and Conditions</a>.
            </p>

            <h2>Warranties</h2>
            <p>
                nativephp.com is provided as-is. We cannot guarantee that
                unexpected errors will not prevent normal use of the Service and
                that the software wil be accessible 100% of the time, although
                every effort is made to reduce the likelihood of such issues.
            </p>

            <p>
                We reserve the right to amend the Platform, and any service or
                material we provide on the Platform, in our sole discretion
                without notice. We will not be liable if for any reason all or
                any part of the Platform is unavailable at any time or for any
                period.
            </p>

            <h2>Changes</h2>
            <p>
                We reserve the right, at our sole discretion, to modify or
                replace these Terms at any time. If a revision is made we will
                try to provide at least 30 days notice prior to any new terms
                taking effect. What constitutes a material change will be
                determined at our sole discretion.
            </p>

            <h2>Waivers</h2>
            <p>
                No delay or failure to exercise any right or remedy provided for
                in this Agreement will be deemed to be a waiver.
            </p>

            <h2>Severability</h2>
            <p>
                If any provision of this Agreement is held invalid or
                unenforceable, for any reason, by any arbitrator, court or
                governmental agency, department, body or tribunal, the remaining
                provisions will remain in effect.
            </p>

            <h2>Governing Law</h2>
            <p>
                This Agreement will be governed by and construed in accordance
                with the laws of the United States of America.
            </p>

            <h2>Contact</h2>
            <p>
                If you have any questions regarding these or the practices of
                this Site, please contact us at
                <a href="mailto:support@nativephp.com">support@nativephp.com</a>
                .
            </p>
        </article>
    </section>
</x-layout>
