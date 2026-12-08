@extends('layouts.app')

@section('title', 'Data Science & AI Program in Collaboration with IIT | Digicrome')
@section('meta_description', 'Advanced Data Science & AI certification in collaboration with IIT. Live classes, IIT faculty sessions, real projects and placement support.')
@section('meta_keywords', 'IIT data science course, IIT AI certification, data science course, Digicrome')

@php
    /*
     | ------------------------------------------------------------------
     | PAGE CONTENT — edit everything here.
     | Values marked TODO are placeholders: replace them with the real
     | partner IIT, fees, dates and numbers before going live.
     | ------------------------------------------------------------------
     */
    $p = [
        'partner'      => 'IIT',                          // TODO: e.g. "IIT Roorkee", "IIT Guwahati"
        'partner_long' => 'Indian Institute of Technology', // TODO: full partner name
        'title'        => 'Data Science & Generative AI Program',
        'subtitle'     => 'Learn Python, Machine Learning, Deep Learning and GenAI from IIT faculty and industry experts — and graduate with a certificate co-branded by the IIT.',
        'rating'       => '4.8',
        'learners'     => '25,000+',
        'duration'     => '9 Months',                     // TODO
        'mode'         => 'Live Online',
        'next_batch'   => '15 Jan 2027',                  // TODO
        'fee'          => '₹ 1,20,000',                   // TODO
        'fee_strike'   => '₹ 1,50,000',                   // TODO
        'emi'          => '₹ 6,667 / month',               // TODO
        'hero_image'   => asset('assets/images/ds-withai-course/Banner-Image.png'), // TODO: swap for your own hero photo
    ];

    $heroPoints = [
        'Certificate co-issued with ' . $p['partner'],
        'Live sessions by IIT faculty & industry mentors',
        '2-day campus immersion at the ' . $p['partner'] . ' campus',
        'Dedicated placement support with 450+ hiring partners',
    ];

    $highlights = [
        ['icon' => 'bi-calendar3',          'value' => $p['duration'], 'label' => 'Program duration'],
        ['icon' => 'bi-camera-video',       'value' => '250+ hrs',     'label' => 'Live interactive learning'],
        ['icon' => 'bi-kanban',             'value' => '30+',          'label' => 'Industry projects'],
        ['icon' => 'bi-mortarboard',        'value' => 'IIT Faculty',  'label' => 'Masterclasses'],
        ['icon' => 'bi-building',           'value' => '2 Days',       'label' => 'Campus immersion'],
        ['icon' => 'bi-briefcase',          'value' => '450+',         'label' => 'Hiring partners'],
    ];

    $skills = ['Python', 'SQL', 'Statistics', 'Exploratory Data Analysis', 'Machine Learning', 'Deep Learning',
               'NLP', 'Computer Vision', 'Generative AI', 'Prompt Engineering', 'RAG & LLM Apps', 'Agentic AI',
               'Power BI', 'MLOps', 'A/B Testing', 'Git'];

    $modules = [
        ['t' => 'Programming Foundations with Python', 'w' => '4 weeks', 'items' => ['Python syntax, data types & control flow', 'Functions, modules & OOP', 'NumPy and Pandas for data wrangling', 'Hands-on: cleaning a real retail dataset']],
        ['t' => 'SQL & Data Management',               'w' => '3 weeks', 'items' => ['Relational databases & joins', 'Window functions & CTEs', 'Query optimisation basics', 'Hands-on: sales analytics in SQL']],
        ['t' => 'Statistics & Exploratory Data Analysis', 'w' => '4 weeks', 'items' => ['Descriptive & inferential statistics', 'Hypothesis testing & A/B tests', 'Visualisation with Matplotlib & Seaborn', 'Storytelling with data']],
        ['t' => 'Machine Learning',                    'w' => '6 weeks', 'items' => ['Regression & classification', 'Trees, ensembles & boosting', 'Clustering & dimensionality reduction', 'Model evaluation & tuning']],
        ['t' => 'Deep Learning',                       'w' => '5 weeks', 'items' => ['Neural networks with PyTorch', 'CNNs for computer vision', 'RNNs, LSTMs & Transformers', 'Transfer learning']],
        ['t' => 'Generative AI & LLMs',                'w' => '5 weeks', 'items' => ['Prompt engineering', 'Embeddings & vector databases', 'Retrieval-augmented generation (RAG)', 'Building AI agents']],
        ['t' => 'MLOps & Deployment',                  'w' => '3 weeks', 'items' => ['Model packaging & APIs', 'CI/CD for ML', 'Monitoring models in production', 'Cloud deployment basics']],
        ['t' => 'Capstone Project',                    'w' => '4 weeks', 'items' => ['Solve an end-to-end industry problem', 'Mentor reviews every week', 'Final presentation to IIT faculty panel']],
    ];

    $projects = [
        ['t' => 'Customer Churn Prediction', 'd' => 'Predict which telecom subscribers are likely to leave and recommend retention offers.', 'tags' => ['Python', 'XGBoost', 'SHAP']],
        ['t' => 'Demand Forecasting',        'd' => 'Forecast weekly product demand for a grocery chain to reduce stock-outs.',            'tags' => ['Time Series', 'Prophet', 'SQL']],
        ['t' => 'Credit Risk Scoring',       'd' => 'Build an explainable loan-default model for a lending business.',                   'tags' => ['Scikit-learn', 'LightGBM', 'Power BI']],
        ['t' => 'Medical Image Classifier',  'd' => 'Detect anomalies in X-ray images using convolutional neural networks.',             'tags' => ['PyTorch', 'CNN', 'OpenCV']],
        ['t' => 'Document Q&A Assistant',    'd' => 'Create a RAG chatbot that answers questions from company policy documents.',        'tags' => ['LLMs', 'LangChain', 'Vector DB']],
        ['t' => 'Review Sentiment Engine',   'd' => 'Classify product reviews and surface the top complaints automatically.',            'tags' => ['NLP', 'Transformers', 'FastAPI']],
    ];

    $tools = ['Python', 'Jupyter', 'Pandas', 'NumPy', 'Scikit-learn', 'TensorFlow', 'PyTorch', 'SQL', 'Power BI',
              'Tableau', 'LangChain', 'Hugging Face', 'OpenAI API', 'Docker', 'Git', 'AWS'];

    $career = [
        ['icon' => 'bi-file-earmark-person', 't' => 'Resume & LinkedIn makeover', 'd' => 'Profiles rebuilt by career coaches to get shortlisted faster.'],
        ['icon' => 'bi-people',              't' => 'Mock interviews',            'd' => 'Technical and HR rounds with working data scientists.'],
        ['icon' => 'bi-person-video3',       't' => '1:1 mentorship',             'd' => 'Personal guidance on projects, portfolio and career path.'],
        ['icon' => 'bi-briefcase',           't' => 'Placement drives',           'd' => 'Exclusive access to openings from our hiring partners.'],
    ];

    $faqs = [
        ['q' => 'Who is this program for?', 'a' => 'Graduates, working professionals and career switchers who want to build a career in data science and AI. No prior coding experience is required — we start from the basics.'],
        ['q' => 'Will I receive a certificate from ' . $p['partner'] . '?', 'a' => 'Yes. On successful completion you receive a certificate issued in collaboration with ' . $p['partner'] . ', along with a Digicrome certificate.'],
        ['q' => 'How are the classes conducted?', 'a' => 'Classes are live and online on weekends, with recordings available. IIT faculty masterclasses and the campus immersion are scheduled during the program.'],
        ['q' => 'What placement support do you provide?', 'a' => 'Resume building, mock interviews, 1:1 mentorship and access to placement drives with our hiring partners.'],
        ['q' => 'Is there an EMI option?', 'a' => 'Yes. No-cost EMI options are available through our financing partners. Talk to an advisor for details.'],
    ];
@endphp

@section('content')
    @include('components.lead-form-popup')

<div class="iitp">

    {{-- ============ HERO ============ --}}
    <section class="iitp-hero">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="iitp-partner">
                        <span class="iitp-partner-logo">IIT</span>
                        <span>In collaboration with<br><b>{{ $p['partner_long'] }}{{ $p['partner'] !== 'IIT' ? ' — ' . $p['partner'] : '' }}</b></span>
                    </div>

                    <h1 class="iitp-h1">{{ $p['title'] }}</h1>
                    <p class="iitp-sub">{{ $p['subtitle'] }}</p>

                    <ul class="iitp-points">
                        @foreach ($heroPoints as $pt)
                            <li><i class="bi bi-check-circle-fill"></i>{{ $pt }}</li>
                        @endforeach
                    </ul>

                    <div class="iitp-ctas">
                        <button type="button" class="iitp-btn iitp-btn--primary" onclick="openModal()">Apply Now</button>
                        <button type="button" class="iitp-btn iitp-btn--ghost" onclick="openModal()"><i class="bi bi-download"></i> Download Brochure</button>
                    </div>

                    <div class="iitp-chips">
                        <div class="iitp-chip"><b><i class="bi bi-star-fill"></i> {{ $p['rating'] }}</b><span>Learner rating</span></div>
                        <div class="iitp-chip"><b>{{ $p['learners'] }}</b><span>Learners trained</span></div>
                        <div class="iitp-chip"><b>{{ $p['duration'] }}</b><span>{{ $p['mode'] }}</span></div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="iitp-visual">
                        <div class="iitp-visual-blob"></div>
                        <div class="iitp-visual-card">
                            <img src="{{ $p['hero_image'] }}" alt="{{ $p['title'] }}" fetchpriority="high">
                        </div>
                        <div class="iitp-float iitp-float--tl">
                            <i class="bi bi-patch-check-fill"></i>
                            <div><b>{{ $p['partner'] }} Certificate</b><span>Co-branded credential</span></div>
                        </div>
                        <div class="iitp-float iitp-float--br">
                            <i class="bi bi-calendar-event"></i>
                            <div><b>Next batch</b><span>{{ $p['next_batch'] }}</span></div>
                        </div>
                        <div class="iitp-float iitp-float--ml">
                            <i class="bi bi-graph-up-arrow"></i>
                            <div><b>Up to 80%</b><span>Average salary hike</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ STICKY SUB-NAV ============ --}}
    <nav class="iitp-subnav">
        <div class="container">
            <div class="iitp-subnav-inner">
                <div class="iitp-subnav-links">
                    <a href="#overview">Overview</a>
                    <a href="#partnership">IIT Partnership</a>
                    <a href="#curriculum">Curriculum</a>
                    <a href="#projects">Projects</a>
                    <a href="#certificate">Certificate</a>
                    <a href="#careers">Career Services</a>
                    <a href="#fees">Fees</a>
                    <a href="#faqs">FAQs</a>
                </div>
                <button type="button" class="iitp-btn iitp-btn--primary iitp-btn--sm" onclick="openModal()">Apply Now</button>
            </div>
        </div>
    </nav>

    {{-- ============ KEY HIGHLIGHTS ============ --}}
    <section class="iitp-sec" id="overview">
        <div class="container">
            <div class="iitp-head">
                <span class="iitp-eyebrow">Program Highlights</span>
                <h2>Everything you need to become job-ready in AI</h2>
            </div>
            <div class="iitp-hl-grid">
                @foreach ($highlights as $h)
                    <div class="iitp-hl">
                        <i class="bi {{ $h['icon'] }}"></i>
                        <b>{{ $h['value'] }}</b>
                        <span>{{ $h['label'] }}</span>
                    </div>
                @endforeach
            </div>

            <div class="iitp-skills">
                <h3>Skills you will master</h3>
                <div class="iitp-tags">
                    @foreach ($skills as $s)<span>{{ $s }}</span>@endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- ============ IIT PARTNERSHIP ============ --}}
    <section class="iitp-sec iitp-sec--dark" id="partnership">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <span class="iitp-eyebrow iitp-eyebrow--light">Academic Partnership</span>
                    <h2 class="text-white">Learn with {{ $p['partner'] }}. Build with industry.</h2>
                    <p class="iitp-muted-light">The curriculum is designed together with {{ $p['partner'] }} faculty, so you get academic depth alongside the practical skills employers hire for.</p>
                    <ul class="iitp-points iitp-points--light">
                        <li><i class="bi bi-check-circle-fill"></i>Masterclasses by {{ $p['partner'] }} professors</li>
                        <li><i class="bi bi-check-circle-fill"></i>2-day immersion on the {{ $p['partner'] }} campus</li>
                        <li><i class="bi bi-check-circle-fill"></i>Capstone evaluated by a faculty panel</li>
                        <li><i class="bi bi-check-circle-fill"></i>Certificate of completion co-issued with {{ $p['partner'] }}</li>
                    </ul>
                </div>
                <div class="col-lg-6">
                    <div class="iitp-partner-grid">
                        <div><b>40+ hrs</b><span>IIT faculty sessions</span></div>
                        <div><b>2 Days</b><span>On-campus immersion</span></div>
                        <div><b>1</b><span>Co-branded certificate</span></div>
                        <div><b>Panel</b><span>Capstone review</span></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ CURRICULUM ============ --}}
    <section class="iitp-sec" id="curriculum">
        <div class="container">
            <div class="iitp-head iitp-head--row">
                <div>
                    <span class="iitp-eyebrow">Curriculum</span>
                    <h2>A structured path from basics to GenAI</h2>
                </div>
                <button type="button" class="iitp-btn iitp-btn--ghost" onclick="openModal()"><i class="bi bi-download"></i> Download Syllabus</button>
            </div>

            <div class="iitp-acc">
                @foreach ($modules as $i => $m)
                    <details class="iitp-acc-item" @if ($i === 0) open @endif>
                        <summary>
                            <span class="iitp-acc-num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="iitp-acc-title">{{ $m['t'] }}</span>
                            <span class="iitp-acc-weeks">{{ $m['w'] }}</span>
                            <i class="bi bi-chevron-down"></i>
                        </summary>
                        <ul>
                            @foreach ($m['items'] as $it)<li>{{ $it }}</li>@endforeach
                        </ul>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============ PROJECTS ============ --}}
    <section class="iitp-sec iitp-sec--tint" id="projects">
        <div class="container">
            <div class="iitp-head">
                <span class="iitp-eyebrow">Hands-on Projects</span>
                <h2>Build a portfolio recruiters notice</h2>
            </div>
            <div class="iitp-proj-grid">
                @foreach ($projects as $pr)
                    <article class="iitp-proj">
                        <h3>{{ $pr['t'] }}</h3>
                        <p>{{ $pr['d'] }}</p>
                        <div class="iitp-proj-tags">@foreach ($pr['tags'] as $t)<span>{{ $t }}</span>@endforeach</div>
                    </article>
                @endforeach
            </div>

            <h3 class="iitp-tools-title">Tools you will work with</h3>
            <div class="iitp-tools">
                @foreach ($tools as $t)<span>{{ $t }}</span>@endforeach
            </div>
        </div>
    </section>

    {{-- ============ CERTIFICATE ============ --}}
    <section class="iitp-sec" id="certificate">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 order-lg-2">
                    <div class="iitp-cert">
                        <div class="iitp-cert-inner">
                            <span class="iitp-cert-logo">IIT</span>
                            <small>Certificate of Completion</small>
                            <b>{{ $p['title'] }}</b>
                            <span class="iitp-cert-name">Your Name</span>
                            <small>in collaboration with {{ $p['partner_long'] }} &amp; Digicrome</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 order-lg-1">
                    <span class="iitp-eyebrow">Certification</span>
                    <h2>Earn a certificate that carries weight</h2>
                    <ul class="iitp-points">
                        <li><i class="bi bi-check-circle-fill"></i>Certificate issued in collaboration with {{ $p['partner'] }}</li>
                        <li><i class="bi bi-check-circle-fill"></i>Shareable on LinkedIn and your resume</li>
                        <li><i class="bi bi-check-circle-fill"></i>Recognised by our 450+ hiring partners</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ CAREER SERVICES ============ --}}
    <section class="iitp-sec iitp-sec--tint" id="careers">
        <div class="container">
            <div class="iitp-head">
                <span class="iitp-eyebrow">Career Services</span>
                <h2>Support until you land the role</h2>
            </div>
            <div class="iitp-career-grid">
                @foreach ($career as $c)
                    <div class="iitp-career">
                        <i class="bi {{ $c['icon'] }}"></i>
                        <h3>{{ $c['t'] }}</h3>
                        <p>{{ $c['d'] }}</p>
                    </div>
                @endforeach
            </div>
            <div class="iitp-stats">
                <div><b>80%</b><span>Avg. salary hike</span></div>
                <div><b>450+</b><span>Hiring partners</span></div>
                <div><b>25,000+</b><span>Learners trained</span></div>
                <div><b>4.8/5</b><span>Learner rating</span></div>
            </div>
        </div>
        {{-- Hiring partner logos from the CMS --}}
        @include('components.trusted-companies')
    </section>

    {{-- ============ FEES ============ --}}
    <section class="iitp-sec" id="fees">
        <div class="container">
            <div class="iitp-head">
                <span class="iitp-eyebrow">Fees &amp; Batches</span>
                <h2>Invest in your future</h2>
            </div>
            <div class="row g-4 justify-content-center">
                <div class="col-lg-5">
                    <div class="iitp-fee">
                        <span class="iitp-fee-tag">Limited seats</span>
                        <small>Program fee</small>
                        <div class="iitp-fee-price">{{ $p['fee'] }} <s>{{ $p['fee_strike'] }}</s></div>
                        <small>+ GST &nbsp;·&nbsp; No-cost EMI from <b>{{ $p['emi'] }}</b></small>
                        <ul>
                            <li><i class="bi bi-check2"></i>All live classes &amp; recordings</li>
                            <li><i class="bi bi-check2"></i>{{ $p['partner'] }} faculty masterclasses</li>
                            <li><i class="bi bi-check2"></i>Campus immersion</li>
                            <li><i class="bi bi-check2"></i>Placement support</li>
                        </ul>
                        <button type="button" class="iitp-btn iitp-btn--primary w-100" onclick="openModal()">Enroll Now</button>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="iitp-batches">
                        <h3>Upcoming batches</h3>
                        {{-- TODO: real batch dates --}}
                        <div class="iitp-batch"><div><b>{{ $p['next_batch'] }}</b><span>Weekend · Sat–Sun · 10 AM – 1 PM</span></div><em>Filling fast</em></div>
                        <div class="iitp-batch"><div><b>15 Feb 2027</b><span>Weekend · Sat–Sun · 7 PM – 10 PM</span></div></div>
                        <div class="iitp-batch"><div><b>15 Mar 2027</b><span>Weekday · Mon–Fri · 8 PM – 10 PM</span></div></div>
                        <button type="button" class="iitp-btn iitp-btn--ghost w-100" onclick="openModal()">Talk to an Advisor</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ FAQ ============ --}}
    <section class="iitp-sec iitp-sec--tint" id="faqs">
        <div class="container">
            <div class="iitp-head">
                <span class="iitp-eyebrow">FAQs</span>
                <h2>Questions, answered</h2>
            </div>
            <div class="iitp-acc iitp-acc--faq">
                @foreach ($faqs as $i => $f)
                    <details class="iitp-acc-item" @if ($i === 0) open @endif>
                        <summary><span class="iitp-acc-title">{{ $f['q'] }}</span><i class="bi bi-chevron-down"></i></summary>
                        <p>{{ $f['a'] }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============ FINAL CTA ============ --}}
    <section class="iitp-final">
        <div class="container">
            <div class="iitp-final-box">
                <div>
                    <h2>Ready to start your AI career with {{ $p['partner'] }}?</h2>
                    <p>Next batch starts {{ $p['next_batch'] }}. Seats are limited.</p>
                </div>
                <button type="button" class="iitp-btn iitp-btn--light" onclick="openModal()">Apply Now</button>
            </div>
        </div>
    </section>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
    .iitp { --brand: #1d4ed8; --brand-2: #f29c12; --ink: #0f172a; --muted: #5b6475; --line: #e5e8ef; --tint: #f5f8ff; color: var(--ink); }
    .iitp h1, .iitp h2, .iitp h3 { color: var(--ink); letter-spacing: -.02em; }
    .iitp h2 { font-size: clamp(1.5rem, 2.6vw, 2.1rem); font-weight: 700; margin: 0 0 12px; }

    /* Buttons */
    .iitp-btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 12px 24px; border-radius: 10px; font-weight: 600; font-size: .95rem; border: 2px solid transparent; cursor: pointer; transition: all .2s; }
    .iitp-btn--primary { background: var(--brand-2); color: #fff; }
    .iitp-btn--primary:hover { background: #d98a0b; }
    .iitp-btn--ghost { background: #fff; color: var(--brand); border-color: var(--brand); }
    .iitp-btn--ghost:hover { background: var(--brand); color: #fff; }
    .iitp-btn--light { background: #fff; color: var(--brand); }
    .iitp-btn--sm { padding: 8px 18px; font-size: .85rem; }

    /* Hero */
    .iitp-hero { position: relative; padding: 60px 0 70px; background: radial-gradient(900px 400px at 85% 20%, #dbe6ff 0%, transparent 60%), linear-gradient(180deg, #f5f8ff 0%, #fff 100%); overflow: hidden; }
    .iitp-partner { display: inline-flex; align-items: center; gap: 12px; padding: 8px 16px 8px 8px; background: #fff; border: 1px solid var(--line); border-radius: 50px; font-size: .8rem; color: var(--muted); line-height: 1.25; box-shadow: 0 4px 14px rgba(15,23,42,.06); margin-bottom: 20px; }
    .iitp-partner b { color: var(--ink); }
    .iitp-partner-logo { width: 40px; height: 40px; border-radius: 50%; display: grid; place-items: center; background: #7a1f1f; color: #fff; font-weight: 800; font-size: .8rem; letter-spacing: .05em; }
    .iitp-h1 { font-size: clamp(1.9rem, 3.6vw, 2.9rem); font-weight: 800; line-height: 1.15; margin: 0 0 14px; }
    .iitp-sub { color: var(--muted); font-size: 1.02rem; line-height: 1.6; margin: 0 0 20px; max-width: 560px; }
    .iitp-points { list-style: none; padding: 0; margin: 0 0 26px; display: grid; gap: 10px; }
    .iitp-points li { display: flex; gap: 10px; align-items: flex-start; font-size: .95rem; }
    .iitp-points i { color: #16a34a; margin-top: 2px; }
    .iitp-points--light li { color: #e2e8f0; }
    .iitp-ctas { display: flex; flex-wrap: wrap; gap: 12px; margin-bottom: 28px; }
    .iitp-chips { display: flex; flex-wrap: wrap; gap: 12px; }
    .iitp-chip { display: flex; flex-direction: column; padding: 10px 18px; background: #fff; border: 1px solid var(--line); border-radius: 12px; }
    .iitp-chip b { font-size: 1.05rem; }
    .iitp-chip b i { color: #f59e0b; }
    .iitp-chip span { font-size: .75rem; color: var(--muted); }

    .iitp-visual { position: relative; max-width: 540px; margin: 0 auto; padding: 30px 20px; }
    .iitp-visual-blob { position: absolute; inset: 0 30px 10px 50px; border-radius: 40% 60% 55% 45% / 50% 45% 55% 50%; background: linear-gradient(135deg, #1d4ed8, #60a5fa); opacity: .9; }
    .iitp-visual-card { position: relative; border-radius: 24px; overflow: hidden; background: #fff; border: 6px solid #fff; box-shadow: 0 30px 60px -20px rgba(29,78,216,.45); aspect-ratio: 4 / 3.4; }
    .iitp-visual-card img { width: 100%; height: 100%; object-fit: cover; object-position: center 35%; transform: scale(1.6); transform-origin: 50% 55%; }
    .iitp-float { position: absolute; display: flex; gap: 10px; align-items: center; padding: 10px 14px; background: #fff; border-radius: 14px; box-shadow: 0 12px 30px rgba(15,23,42,.15); font-size: .78rem; animation: iitpFloat 4s ease-in-out infinite; }
    .iitp-float i { font-size: 1.4rem; color: var(--brand); }
    .iitp-float b { display: block; font-size: .85rem; }
    .iitp-float span { color: var(--muted); }
    .iitp-float--tl { top: 8px; left: -10px; }
    .iitp-float--br { bottom: 6px; right: -6px; animation-delay: 1.3s; }
    .iitp-float--ml { top: 52%; left: -30px; animation-delay: 2.6s; }
    .iitp-float--ml i { color: #16a34a; }
    @keyframes iitpFloat { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-8px); } }

    /* Sub nav */
    .iitp-subnav { position: sticky; top: 0; z-index: 50; background: #fff; border-bottom: 1px solid var(--line); box-shadow: 0 2px 10px rgba(15,23,42,.04); }
    .iitp-subnav-inner { display: flex; align-items: center; justify-content: space-between; gap: 16px; }
    .iitp-subnav-links { display: flex; gap: 4px; overflow-x: auto; scrollbar-width: none; }
    .iitp-subnav-links a { padding: 16px 14px; white-space: nowrap; font-size: .9rem; font-weight: 600; color: var(--muted); text-decoration: none; border-bottom: 3px solid transparent; }
    .iitp-subnav-links a:hover, .iitp-subnav-links a.active { color: var(--brand); border-bottom-color: var(--brand); }

    /* Sections */
    .iitp-sec { padding: 70px 0; scroll-margin-top: 60px; }
    .iitp-sec--tint { background: var(--tint); }
    .iitp-sec--dark { background: linear-gradient(135deg, #0b1b4d, #1d3a8a); }
    .iitp-head { text-align: center; max-width: 680px; margin: 0 auto 36px; }
    .iitp-head--row { display: flex; justify-content: space-between; align-items: flex-end; text-align: left; max-width: none; flex-wrap: wrap; gap: 16px; }
    .iitp-eyebrow { display: inline-block; font-size: .75rem; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; color: var(--brand-2); margin-bottom: 8px; }
    .iitp-eyebrow--light { color: #fbbf24; }
    .iitp-muted-light { color: #cbd5e1; margin-bottom: 20px; }

    .iitp-hl-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 16px; }
    .iitp-hl { padding: 22px 18px; border: 1px solid var(--line); border-radius: 14px; background: #fff; text-align: center; transition: all .2s; }
    .iitp-hl:hover { border-color: var(--brand); transform: translateY(-3px); }
    .iitp-hl i { font-size: 1.6rem; color: var(--brand); }
    .iitp-hl b { display: block; font-size: 1.15rem; margin: 8px 0 2px; }
    .iitp-hl span { font-size: .8rem; color: var(--muted); }
    .iitp-skills { margin-top: 44px; text-align: center; }
    .iitp-skills h3 { font-size: 1.15rem; font-weight: 700; margin-bottom: 16px; }
    .iitp-tags { display: flex; flex-wrap: wrap; justify-content: center; gap: 10px; }
    .iitp-tags span { padding: 8px 16px; border-radius: 50px; background: var(--tint); border: 1px solid #d8e2fb; font-size: .85rem; font-weight: 500; }

    .iitp-partner-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .iitp-partner-grid div { padding: 26px 20px; border-radius: 16px; background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.14); }
    .iitp-partner-grid b { display: block; font-size: 1.6rem; color: #fff; }
    .iitp-partner-grid span { color: #cbd5e1; font-size: .85rem; }

    /* Accordion */
    .iitp-acc { max-width: 880px; margin: 0 auto; display: grid; gap: 12px; }
    .iitp-acc-item { border: 1px solid var(--line); border-radius: 12px; background: #fff; overflow: hidden; }
    .iitp-acc-item[open] { border-color: var(--brand); box-shadow: 0 8px 24px -12px rgba(29,78,216,.35); }
    .iitp-acc-item summary { display: flex; align-items: center; gap: 14px; padding: 16px 20px; cursor: pointer; list-style: none; font-weight: 600; }
    .iitp-acc-item summary::-webkit-details-marker { display: none; }
    .iitp-acc-num { width: 34px; height: 34px; border-radius: 8px; display: grid; place-items: center; background: var(--tint); color: var(--brand); font-size: .85rem; font-weight: 700; flex-shrink: 0; }
    .iitp-acc-title { flex: 1; }
    .iitp-acc-weeks { font-size: .78rem; color: var(--muted); font-weight: 500; }
    .iitp-acc-item summary .bi-chevron-down { transition: transform .2s; color: var(--muted); }
    .iitp-acc-item[open] summary .bi-chevron-down { transform: rotate(180deg); }
    .iitp-acc-item ul { margin: 0; padding: 0 20px 18px 68px; color: var(--muted); display: grid; gap: 6px; font-size: .92rem; }
    .iitp-acc-item p { margin: 0; padding: 0 20px 18px; color: var(--muted); font-size: .92rem; line-height: 1.6; }

    /* Projects & tools */
    .iitp-proj-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 18px; }
    .iitp-proj { padding: 22px; border-radius: 14px; background: #fff; border: 1px solid var(--line); border-top: 4px solid var(--brand); }
    .iitp-proj h3 { font-size: 1.05rem; font-weight: 700; margin-bottom: 8px; }
    .iitp-proj p { color: var(--muted); font-size: .9rem; margin-bottom: 14px; }
    .iitp-proj-tags { display: flex; flex-wrap: wrap; gap: 6px; }
    .iitp-proj-tags span { font-size: .72rem; font-weight: 600; padding: 4px 10px; border-radius: 6px; background: var(--tint); color: var(--brand); }
    .iitp-tools-title { text-align: center; font-size: 1.15rem; font-weight: 700; margin: 48px 0 16px; }
    .iitp-tools { display: grid; grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); gap: 12px; }
    .iitp-tools span { padding: 14px; text-align: center; border-radius: 10px; background: #fff; border: 1px solid var(--line); font-weight: 600; font-size: .88rem; }

    /* Certificate */
    .iitp-cert { padding: 14px; border-radius: 18px; background: linear-gradient(135deg, #f29c12, #1d4ed8); box-shadow: 0 30px 50px -25px rgba(15,23,42,.4); transform: rotate(-2deg); max-width: 500px; margin: 0 auto; }
    .iitp-cert-inner { background: #fffdf7; border-radius: 10px; padding: 34px 26px; text-align: center; display: flex; flex-direction: column; align-items: center; gap: 8px; border: 1px dashed #d6c79c; }
    .iitp-cert-logo { width: 54px; height: 54px; border-radius: 50%; display: grid; place-items: center; background: #7a1f1f; color: #fff; font-weight: 800; }
    .iitp-cert-inner small { color: var(--muted); letter-spacing: .08em; text-transform: uppercase; font-size: .68rem; }
    .iitp-cert-inner b { font-size: 1.1rem; }
    .iitp-cert-name { font-family: Georgia, serif; font-style: italic; font-size: 1.6rem; color: var(--brand); border-bottom: 1px solid #d6c79c; padding: 0 30px 4px; }

    /* Career */
    .iitp-career-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 18px; }
    .iitp-career { padding: 24px; border-radius: 14px; background: #fff; border: 1px solid var(--line); }
    .iitp-career i { font-size: 1.6rem; color: var(--brand-2); }
    .iitp-career h3 { font-size: 1.02rem; font-weight: 700; margin: 12px 0 6px; }
    .iitp-career p { color: var(--muted); font-size: .88rem; margin: 0; }
    .iitp-stats { margin-top: 28px; display: grid; grid-template-columns: repeat(4, 1fr); border-radius: 16px; background: var(--brand); color: #fff; overflow: hidden; }
    .iitp-stats div { padding: 24px 16px; text-align: center; border-right: 1px solid rgba(255,255,255,.2); }
    .iitp-stats div:last-child { border-right: 0; }
    .iitp-stats b { display: block; font-size: 1.6rem; }
    .iitp-stats span { font-size: .82rem; opacity: .85; }

    /* Fees */
    .iitp-fee, .iitp-batches { height: 100%; padding: 28px; border-radius: 16px; background: #fff; border: 1px solid var(--line); box-shadow: 0 20px 40px -28px rgba(15,23,42,.35); }
    .iitp-fee { position: relative; border: 2px solid var(--brand); }
    .iitp-fee-tag { position: absolute; top: -12px; right: 20px; background: var(--brand-2); color: #fff; font-size: .72rem; font-weight: 700; padding: 4px 12px; border-radius: 50px; }
    .iitp-fee small { color: var(--muted); }
    .iitp-fee-price { font-size: 2rem; font-weight: 800; margin: 4px 0; }
    .iitp-fee-price s { font-size: 1rem; color: #94a3b8; font-weight: 500; }
    .iitp-fee ul { list-style: none; padding: 0; margin: 18px 0 22px; display: grid; gap: 8px; font-size: .92rem; }
    .iitp-fee ul i { color: #16a34a; margin-right: 6px; }
    .iitp-batches h3 { font-size: 1.1rem; font-weight: 700; margin-bottom: 16px; }
    .iitp-batch { display: flex; justify-content: space-between; align-items: center; padding: 14px 16px; border: 1px solid var(--line); border-radius: 10px; margin-bottom: 12px; }
    .iitp-batch b { display: block; }
    .iitp-batch span { font-size: .8rem; color: var(--muted); }
    .iitp-batch em { font-style: normal; font-size: .72rem; font-weight: 700; color: #dc2626; background: #fee2e2; padding: 3px 10px; border-radius: 50px; }

    /* Final CTA */
    .iitp-final { padding: 0 0 70px; }
    .iitp-final-box { display: flex; justify-content: space-between; align-items: center; gap: 20px; flex-wrap: wrap; padding: 36px 40px; border-radius: 20px; background: linear-gradient(135deg, #1d4ed8, #0b1b4d); }
    .iitp-final-box h2 { color: #fff; margin: 0 0 4px; }
    .iitp-final-box p { color: #cbd5e1; margin: 0; }

    @media (max-width: 991px) {
        .iitp-hero { padding: 40px 0 50px; }
        .iitp-visual { margin-top: 10px; }
        .iitp-stats { grid-template-columns: 1fr 1fr; }
        .iitp-stats div:nth-child(2) { border-right: 0; }
    }
    @media (max-width: 575px) {
        .iitp-sec { padding: 50px 0; }
        .iitp-float--ml { display: none; }
        .iitp-float--tl { left: 0; }
        .iitp-float--br { right: 0; }
        .iitp-subnav .iitp-btn { display: none; }
        .iitp-final-box { padding: 28px 22px; }
        .iitp-acc-item ul { padding-left: 20px; }
    }
</style>

<script>
    // Highlight the sub-nav link for the section in view.
    (function () {
        const links = document.querySelectorAll('.iitp-subnav-links a');
        const map = {};
        links.forEach(a => map[a.getAttribute('href').slice(1)] = a);
        const io = new IntersectionObserver(entries => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    links.forEach(a => a.classList.remove('active'));
                    map[e.target.id] && map[e.target.id].classList.add('active');
                }
            });
        }, { rootMargin: '-40% 0px -55% 0px' });
        Object.keys(map).forEach(id => { const el = document.getElementById(id); el && io.observe(el); });
    })();
</script>
@endsection
