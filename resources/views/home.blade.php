<x-layout>
    <main id="main-content" tabindex="-1">
        <!-- Hero Section -->
        @include('_banner')

        <!-- About Section -->
        <section id="about" class="about-section">
            <div class="about-image-wrapper">
                <div class="about-image">
                    <img src="{{ url('/images/about-me.jpg') }}" alt="Shrishti Sharma" />
                </div>
            </div>

            <div class="about-content">
                <div class="freelance-badge">
                    Open to full-time roles
                </div>

                <span class="section-label">About</span>

                <h2 class="about-heading">Building digital experiences that make an impact</h2>

                <div class="about-text">
                    <p>I'm a developer with 8+ years of experience building web applications and CMS platforms. Most recently I spent four years at EBSCO Information Services, building React and Next.js features for a platform used by job seekers and employers and leading its accessibility work to WCAG 2.2 AA. I love turning complex problems into elegant, accessible, user-focused solutions.</p>

                    <p>I work across the stack with JavaScript, TypeScript, React, PHP, and ASP.NET C#, building REST APIs and reusable, scalable application architecture. I'm just as comfortable troubleshooting tricky production issues as I am shaping component systems documented in Storybook, collaborating with cross-functional Agile teams along the way.</p>

                    <p>I've delivered award-winning projects including <a href="https://www.ogilvielaw.com/" target="_blank" rel="noopener noreferrer">Ogilvie<span class="sr-only"> (opens in a new tab)</span></a> (ACE Award for best website under $50K), <a href="https://mcsnet.ca/" target="_blank" rel="noopener noreferrer">MCSnet<span class="sr-only"> (opens in a new tab)</span></a>, <a href="https://kagcanada.ca/" target="_blank" rel="noopener noreferrer">KAG Canada<span class="sr-only"> (opens in a new tab)</span></a>, and <a href="https://alwaysplumbing.ca/" target="_blank" rel="noopener noreferrer">Always Plumbing & Heating<span class="sr-only"> (opens in a new tab)</span></a>.</p>

                    <p>When I'm not coding, you'll find me trekking through nature trails, sketching new ideas, or exploring Edmonton's food scene.</p>
                </div>
            </div>
        </section>

        <!-- Skills Section -->
        <section class="skills-marquee-section">
            <div class="skills-header">
                <span class="section-label">Skills</span>
                <h2 class="skills-heading">Tools &amp; technologies I work with</h2>
            </div>

            <div class="skills-grid">
                <div class="skills-group">
                    <h3 class="skills-group-title">Frontend</h3>
                    <div class="skills-pills">
                        <span class="skill-item">React <span class="years">3+ yrs</span></span>
                        <span class="skill-item">TypeScript <span class="years">2+ yrs</span></span>
                        <span class="skill-item">JavaScript <span class="years">8+ yrs</span></span>
                        <span class="skill-item">HTML <span class="years">8+ yrs</span></span>
                        <span class="skill-item">CSS <span class="years">8+ yrs</span></span>
                        <span class="skill-item">SASS <span class="years">4.5+ yrs</span></span>
                        <span class="skill-item">Tailwind <span class="years">2+ yrs</span></span>
                        <span class="skill-item">jQuery <span class="years">6+ yrs</span></span>
                    </div>
                </div>

                <div class="skills-group">
                    <h3 class="skills-group-title">Backend &amp; Data</h3>
                    <div class="skills-pills">
                        <span class="skill-item">PHP <span class="years">4.5+ yrs</span></span>
                        <span class="skill-item">Laravel <span class="years">3+ yrs</span></span>
                        <span class="skill-item">C# / ASP.NET Core</span>
                        <span class="skill-item">Node.js / Express</span>
                        <span class="skill-item">GraphQL / Apollo</span>
                        <span class="skill-item">Next.js <span class="years">1.5+ yrs</span></span>
                        <span class="skill-item">WordPress <span class="years">4.5+ yrs</span></span>
                        <span class="skill-item">Drupal <span class="years">3+ yrs</span></span>
                        <span class="skill-item">Payload CMS <span class="years">1.5+ yrs</span></span>
                        <span class="skill-item">MySQL <span class="years">4.5+ yrs</span></span>
                        <span class="skill-item">PostgreSQL <span class="years">1+ yrs</span></span>
                    </div>
                </div>

                <div class="skills-group">
                    <h3 class="skills-group-title">Tooling &amp; Practices</h3>
                    <div class="skills-pills">
                        <span class="skill-item">Git <span class="years">6+ yrs</span></span>
                        <span class="skill-item">Docker <span class="years">2+ yrs</span></span>
                        <span class="skill-item">Storybook <span class="years">2+ yrs</span></span>
                        <span class="skill-item">AWS <span class="years">2+ yrs</span></span>
                        <span class="skill-item">Webpack <span class="years">3+ yrs</span></span>
                        <span class="skill-item">REST APIs <span class="years">5+ yrs</span></span>
                        <span class="skill-item">Agile/Scrum <span class="years">3+ yrs</span></span>
                        <span class="skill-item">Responsive Design <span class="years">6+ yrs</span></span>
                        <span class="skill-item">Accessibility (WCAG 2.2 AA) <span class="years">3 yrs</span></span>
                        <span class="skill-item">Vitest <span class="years">1+ yrs</span></span>
                        <span class="skill-item">Playwright <span class="years">1+ yrs</span></span>
                        <span class="skill-item">GitHub Actions <span class="years">1+ yrs</span></span>
                        <span class="skill-item">Keycloak / SSO <span class="years">2+ yrs</span></span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Work Section -->
        <section id="work" class="work-section">
            <div class="work-header">
                <span class="section-label">Selected Work</span>
                <h2 class="work-heading">Projects I've <span>Built</span></h2>
            </div>

            @php
                // The first three (by sort order) are featured as cards;
                // the rest are listed compactly under "More work".
                $featured = $works->take(3);
                $moreWork = $works->slice(3);
            @endphp

            @if($featured->count())
                <div class="work-list">
                    @foreach ($featured->values() as $index => $work)
                        <x-work-card :work="$work" :index="$index + 1" />
                    @endforeach
                </div>
            @endif

            @if($moreWork->count())
                <div class="more-work">
                    <h3 class="more-work-label">More work</h3>
                    <ul class="more-work-list">
                        @foreach ($moreWork as $work)
                            @php
                                $primaryUrl = $work->website_url ?: $work->github_url;
                                $rawFeatures = str_ireplace(['<span>', '</span>'], ',', $work->features ?? '');
                                $features = array_filter(array_map('trim', explode(',', strip_tags($rawFeatures))));
                            @endphp
                            <li class="more-work-item">
                                <h4 class="more-work-title">
                                    @if($primaryUrl)
                                        <a href="{{ $primaryUrl }}" target="_blank" rel="noopener noreferrer">{{ $work->title }}<span class="sr-only"> (opens in a new tab)</span></a>
                                    @else
                                        {{ $work->title }}
                                    @endif
                                </h4>
                                <div class="more-work-body">
                                    <p class="more-work-description">{{ strip_tags($work->description) }}</p>
                                    @if(!empty($features))
                                        <div class="project-tech">
                                            @foreach($features as $feature)
                                                <span>{{ $feature }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                                <div class="more-work-links">
                                    @if(!empty($work->website_url))
                                        <a href="{{ $work->website_url }}" target="_blank" rel="noopener noreferrer" class="project-link">Live Site<span class="sr-only"> (opens in a new tab)</span></a>
                                    @endif
                                    @if(!empty($work->github_url))
                                        <a href="{{ $work->github_url }}" target="_blank" rel="noopener noreferrer" class="project-link">GitHub<span class="sr-only"> (opens in a new tab)</span></a>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </section>

        <!-- Contact Section -->
        <section id="contact" class="contact-section">
            <span class="section-label">Contact</span>

            <h2 class="contact-heading">Let's work<br>together</h2>

            <p class="contact-subtext">
                I'm looking for my next full-time frontend or full-stack role. Hiring, or have a project in mind? I'd love to hear from you.
            </p>

            <a href="mailto:sshrishti14@gmail.com" class="magnetic-btn">
                <span class="magnetic-btn-inner contact-email">sshrishti14@gmail.com</span>
            </a>

            <div class="contact-socials">
                <a href="https://github.com/ssharma14" target="_blank" rel="noopener noreferrer" class="social-link">GitHub<span class="sr-only"> (opens in a new tab)</span></a>
                <a href="https://www.linkedin.com/in/shrishti-s-4b03aa9a/" target="_blank" rel="noopener noreferrer" class="social-link">LinkedIn<span class="sr-only"> (opens in a new tab)</span></a>
            </div>
        </section>

    </main>

    @include('_footer')
</x-layout>
