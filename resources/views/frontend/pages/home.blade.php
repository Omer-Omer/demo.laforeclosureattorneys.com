@extends('frontend.layouts.master')
@section('title','LAForeclosureAttorneys.com | Los Angeles Foreclosure Attorneys')
@section('meta_description','Los Angeles foreclosure information, attorney directory, foreclosure process guidance, resources, and confidential inquiry access.')
@section('hide_layout_header', true)
@section('hide_layout_footer', true)
@php
$quickLinks=[
    ['file-earmark-text','Received a Notice?','Understand what to do.','#notices'],
    ['calendar3','Sale Date Scheduled?','Know your timeline.','#contact'],
    ['chat-dots','Questions About Your Servicer?','Get clear answers.','#faq'],
    ['person-lines-fill','Need an Attorney?','Connect with local firms.','#firms'],
];
$notices=[
    ['file-earmark-text','Notice of Default','A trustee, lender, or mortgagee or authorized agent may record this notice of non-judicial pre-foreclosure requirements are satisfied.'],
    ['calendar2-week','Notice of Trustee’s Sale','This notice sets a proposed sale date. The sale may later be postponed or canceled.'],
    ['envelope','Other Mortgage or Servicing Notice','Review payoff demand, account changes and other important communications.'],
];
$homeSteps=[
    ['Read Every Page','eye'],
    ['Confirm Any Scheduled Sale Date','calendar-check'],
    ['Save Servicer Letters and Emails','archive'],
    ['Gather Payment and Account Records','folder2-open'],
    ['File - Not Rely Only on Verbal Promises','file-lock'],
    ['Speak With a Qualified California Attorney','person-check'],
];
$timeline=[
    ['Missed Payments and Servicer Outreach','You may miss payments and receive outreach from your servicer.'],
    ['Required Pre-Foreclosure Contact When Applicable','Your servicer must contact you to explore loss mitigation when required.'],
    ['Notice of Default Recorded','A Notice of Default may be recorded.'],
    ['At Least Three Months Generally Elapse','At least three months generally pass before a sale can be set.'],
    ['Notice of Trustee’s Sale','A Notice of Trustee’s Sale is recorded with a proposed sale date.'],
    ['Sale May Proceed, Be Prepared or Be Canceled','A sale may proceed, be postponed or be canceled.'],
];
$review=[
    ['clock','Notice and Timeline Review'],
    ['receipt','Loan Servicing Review'],
    ['shuffle','Dual Tracking Concerns'],
    ['house-exclamation','Wrongful Foreclosure Claims'],
    ['bank','Bankruptcy Considerations'],
    ['house-check','Title, Lien and Ownership Issues'],
];
$firms=[
    ['Anderson & Howe Law Group','Los Angeles','James Anderson',['Foreclosure Defense','Litigation','Mediation']],
    ['Beverly Foreclosure Counsel','Beverly Hills','Maria Lopez',['Foreclosure Defense','Wrongful Claims','Short-Sale Defense']],
    ['Carter Property Law Group','Los Angeles','David Carter',['Foreclosure Defense','Litigation','English']],
    ['Davis Homeowners Legal','West Adams','Loan Chen',['Foreclosure Defense','Litigation','Short Sales']],
    ['Elliott & Park, LLP','Pasadena','Michael Elliott',['Foreclosure Defense','Loan Modification','Mediation']],
    ['Garcia Real Estate Law','East Hollywood','Gabriel Garcia',['Title Disputes','Foreclosure Defense','Litigation']],
    ['Horizon Legal Group','Glendale','Theresa Reyes',['Foreclosure Defense','Litigation','Short-Sale Defense']],
    ['Kim Foreclosure Counsel','Long Beach','Jennifer Kim',['Loan Modification','Foreclosure Defense','Litigation']],
    ['Lopez Homeowner Law','Los Angeles','Carlos Lopez',['Foreclosure Defense','Mediation','Short-Sale']],
    ['Reyes & Associates','Glendale','Denise Reyes',['Foreclosure Defense','Litigation','Spanish']],
    ['Pacific Property Defense','Santa Monica','Alvin Wong',['Foreclosure Defense','Alternative Solutions','Mandarin']],
    ['Westside Foreclosure Law','Santa Monica','Jessica Walker',['Foreclosure Defense','Litigation','Sales Law']],
];
$resources=[
    ['What a Notice of Default Means','Understand the meaning and your official sources listed.'],
    ['Understanding the Notice of Trustee’s Sale','Learn when a sale is issued and what it means for you.'],
    ['Federal 120-Day Foreclosure Rule','Learn when federal law generally applies in foreclosure cases.'],
    ['California Pre-Foreclosure Contact Requirements','Learn when servicers must contact and what options may be required.'],
    ['Reinstatement Before a Trustee’s Sale','Understand available reinstatement and your options before the sale.'],
    ['Foreclosure Rescue Scam Warning','Learn how to avoid common scams and protect yourself.'],
];
$cities=['Los Angeles','Long Beach','Pasadena','Glendale','Anaheim','Irvine','Beverly Hills','Inglewood','Downey','Pomona','Lancaster','West Covina'];
$docs=[
    ['Notice of Default','file-earmark-text'],
    ['Notice of Trustee’s Sale','file-earmark-ruled'],
    ['Mortgage Statements','journal-text'],
    ['Payoff Letter','file-text'],
    ['Loan Modification Correspondence','envelope-paper'],
    ['Bankruptcy, Title or Lien Documents','briefcase'],
];
$faqs=[
    'What does a foreclosure notice mean?',
    'Does submitting an inquiry stop a trustee’s sale?',
    'How can I verify whether a sale was postponed?',
    'Can I reinstate my mortgage before a sale?',
    'When should I contact a HUD-approved counselor?',
    'How do I verify a California attorney’s license?',
];
@endphp
@section('page_css')
<style>
    :root{--navy:#062946;--blue:#0e4778;--green:#1d6b3b;--line:#d7dee5;--paper:#f8fafc;--gold:#f6b439}
    body{background:#fff;color:#0b2541;font-family:Arial,Helvetica,sans-serif}
    .bg-navy{background:var(--navy)}
    .bg-green{background:var(--green)}
    .text-navy{color:var(--navy)}
    .text-green{color:var(--green)}
    .border-soft{border-color:var(--line)!important}
    .section-title{font-family:Georgia,serif;color:var(--navy);font-weight:700}
    .mini-text{font-size:.95rem}
    .micro-text{font-size:.875rem}
    .btn-navy{--bs-btn-bg:var(--navy);--bs-btn-border-color:var(--navy);--bs-btn-color:#fff;--bs-btn-hover-bg:#0b3b63;--bs-btn-hover-border-color:#0b3b63;--bs-btn-hover-color:#fff}
    .btn-green{--bs-btn-bg:var(--green);--bs-btn-border-color:var(--green);--bs-btn-color:#fff;--bs-btn-hover-bg:#15512c;--bs-btn-hover-border-color:#15512c;--bs-btn-hover-color:#fff}
    .btn-outline-navy{--bs-btn-color:var(--navy);--bs-btn-border-color:var(--navy);--bs-btn-hover-bg:var(--navy);--bs-btn-hover-border-color:var(--navy);--bs-btn-hover-color:#fff}
    .brand-logo{width:255px;max-width:62vw}
    .hero-photo{min-height:390px;background:url('{{ asset('images/hero-foreclosure-la.png') }}') right center/cover no-repeat}
    .family-photo{min-height:255px;object-fit:cover}
    .icon-tile{width:2.15rem;height:2.15rem}
    .timeline-line:before{content:"";position:absolute;left:1rem;top:2.5rem;bottom:.4rem;border-left:1px dashed #8fb29b}
    .firm-photo{height:100%;min-height:205px;object-fit:cover;object-position:center top}
    .firm-card .card-body{min-height:205px}
    .shadow-light{box-shadow:0 .25rem .8rem rgba(8,31,58,.08)}
    .form-control,.form-select,.card,.accordion-item{border-color:var(--line)}
    .pagination{--bs-pagination-color:var(--navy);--bs-pagination-border-color:var(--line);--bs-pagination-hover-color:#fff;--bs-pagination-hover-bg:var(--navy);--bs-pagination-hover-border-color:var(--navy);--bs-pagination-active-bg:var(--navy);--bs-pagination-active-border-color:var(--navy);--bs-pagination-disabled-color:#8a98a8}
    .home-header{z-index:1030}
    .topline{font-size:.875rem;letter-spacing:.02em}
    @media(min-width:992px){.home-header .navbar-brand{width:40%;max-width:420px}.home-header .brand-logo{width:100%;max-width:100%}}
    @media(max-width:991.98px){.hero-photo{min-height:480px;background-position:center}.timeline-line:before{display:none}.firm-photo{height:180px}}
</style>
@endsection
@section('content')
<header class="home-header sticky-top shadow-sm">
    <section class="bg-navy text-white topline py-1">
        <div class="container page-wrap text-center">Los Angeles County Foreclosure Information &amp; Attorney Access</div>
    </section>

    <nav class="navbar navbar-expand-lg bg-white py-2 border-bottom">
        <div class="container page-wrap">
            <a class="navbar-brand py-0" href="{{ route('home') }}"><img class="brand-logo" src="{{ asset('images/logo.jpg') }}" alt="LAForeclosureAttorneys.com"></a>
            <button class="navbar-toggler rounded-0" type="button" data-bs-toggle="collapse" data-bs-target="#homeNav" aria-controls="homeNav" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse justify-content-end" id="homeNav">
                <ul class="navbar-nav gap-lg-3 fw-semibold micro-text">
                    <li class="nav-item"><a class="nav-link text-navy" href="#process">Foreclosure Process</a></li>
                    <li class="nav-item"><a class="nav-link text-navy" href="#notices">Notices Explained</a></li>
                    <li class="nav-item"><a class="nav-link text-navy" href="#firms">Attorney Firms</a></li>
                    <li class="nav-item"><a class="nav-link text-navy" href="#resources">Resources</a></li>
                    <li class="nav-item"><a class="nav-link text-navy" href="#how">How It Works</a></li>
                    <li class="nav-item"><a class="nav-link text-navy" href="#contact">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>
</header>

<section class="hero-photo d-flex align-items-center">
    <div class="container page-wrap">
        <div class="col-lg-5 py-4">
            <h1 class="section-title display-6 lh-1 mb-3">Facing Foreclosure in Los Angeles? Know the Process. Understand Your Legal Options.</h1>
            <p class="mini-text fw-semibold lh-sm mb-3">Review clear California foreclosure information and connect with top-rated local attorneys who focus specifically on helping homeowners.</p>
            <div class="d-flex flex-wrap gap-3">
                <a class="btn btn-navy btn-sm rounded-0 px-4" href="#firms">View Attorney Firms</a>
                <a class="btn btn-outline-navy btn-sm rounded-0 px-4" href="#process">Learn the Foreclosure Process</a>
            </div>
        </div>
    </div>
</section>

<section class="container page-wrap py-3">
    <div class="row g-0 border-bottom border-soft">
        @foreach($quickLinks as [$icon,$title,$copy,$href])
            <a class="col-sm-6 col-lg-3 d-flex align-items-center justify-content-center gap-3 text-decoration-none text-navy border-end border-soft py-3 px-2" href="{{$href}}">
                <i class="bi bi-{{$icon}} fs-3"></i>
                <span><b class="d-block mini-text">{{$title}}</b><small class="micro-text text-secondary">{{$copy}}</small></span>
            </a>
        @endforeach
    </div>
</section>

<section class="container page-wrap pb-3" id="notices">
    <h2 class="section-title h5 text-center mb-3">Start With the Notice You Received</h2>
    <div class="row g-3">
        @foreach($notices as [$icon,$title,$copy])
            <div class="col-md-4">
                <article class="card rounded-0 h-100 text-center shadow-light">
                    <div class="card-body px-4 py-3">
                        <i class="bi bi-{{$icon}} fs-1 text-green"></i>
                        <h3 class="section-title h6 mt-2 mb-2">{{$title}}</h3>
                        <p class="mini-text lh-sm mb-0">{{$copy}}</p>
                    </div>
                </article>
            </div>
        @endforeach
    </div>
    <div class="text-center mt-3">
        <a class="btn btn-outline-navy btn-sm rounded-0 px-5" href="#resources">View All Foreclosure Resources</a>
    </div>
</section>

<section class="container page-wrap py-3">
    <div class="row g-4 align-items-center">
        <div class="col-lg-5">
            <img class="family-photo w-100 rounded-1 shadow-light" src="https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=900&q=85" alt="Homeowner meeting with foreclosure professionals">
        </div>
        <div class="col-lg-7">
            <h2 class="section-title h3 text-center mb-3">Your Home Matters. Start With<br class="d-none d-md-block"> These Important Steps.</h2>
            <div class="row row-cols-2 row-cols-lg-3 g-3">
                @foreach($homeSteps as [$title,$icon])
                    <div class="col">
                        <div class="border border-soft bg-white text-center h-100 p-3">
                            <span class="icon-tile rounded-circle bg-success-subtle text-green d-inline-grid align-items-center justify-content-center mb-2"><i class="bi bi-{{$icon}}"></i></span>
                            <b class="d-block mini-text lh-sm">{{$title}}</b>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="alert alert-warning rounded-0 border-0 d-flex align-items-center gap-2 mini-text mt-3 mb-0 py-2" role="alert">
                <i class="bi bi-exclamation-triangle-fill fs-3 text-warning"></i>
                <span>Submitting an inquiry does not stop or postpone a trustee’s sale. Confirm the current sale status directly with the trustee.</span>
            </div>
        </div>
    </div>
</section>

<section class="container page-wrap py-3" id="process">
    <div class="row g-4 align-items-center">
        <div class="col-lg-4">
            <h2 class="section-title h3">Typical California Nonjudicial Foreclosure Sequence</h2>
            <ul class="list-unstyled mini-text mb-0">
                <li class="d-flex gap-2 border-bottom py-2"><i class="bi bi-mailbox text-navy"></i><span>Federal law generally protects the first servicer’s action for most owner-occupied loans.</span></li>
                <li class="d-flex gap-2 border-bottom py-2"><i class="bi bi-calendar-range text-navy"></i><span>Subsequent California laws require notice and timing before sale.</span></li>
                <li class="d-flex gap-2 border-bottom py-2"><i class="bi bi-bank text-navy"></i><span>At least three required public notices must be recorded, 30 days each.</span></li>
                <li class="d-flex gap-2 py-2"><i class="bi bi-check2-circle text-navy"></i><span>Reinstatement is generally available up to five business days before the scheduled sale.</span></li>
            </ul>
        </div>
        <div class="col-lg-8">
            <div class="row row-cols-1 row-cols-md-2 g-2 position-relative timeline-line">
                @foreach($timeline as $index => [$title,$copy])
                    <div class="col">
                        <div class="d-flex gap-3 p-2">
                            <span class="badge rounded-circle bg-green align-self-start mt-1">{{$index + 1}}</span>
                            <div>
                                <h3 class="h6 mb-1 fw-bold">{{$title}}</h3>
                                <p class="micro-text text-secondary mb-0">{{$copy}}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <p class="micro-text text-center text-secondary mb-0 mt-3">Sources: California Civil Code Sections 2923.5, 2924, 2924c, CFPB Regulation X Section 1024.41.</p>
        </div>
    </div>
</section>

<section class="container page-wrap py-2">
    <h2 class="section-title h5 text-center mb-3">Foreclosure Matters an Attorney May Review</h2>
    <div class="row row-cols-2 row-cols-lg-6 g-2">
        @foreach($review as [$icon,$title])
            <div class="col">
                <div class="border border-soft bg-white text-center h-100 py-3 px-2">
                    <i class="bi bi-{{$icon}} fs-2 text-green"></i>
                    <b class="d-block micro-text lh-sm mt-2">{{$title}}</b>
                </div>
            </div>
        @endforeach
    </div>
    <div class="row g-0 mt-2">
        <div class="col-md-8 bg-navy text-white d-flex align-items-center gap-3 p-3">
            <i class="bi bi-exclamation-triangle fs-1 text-warning"></i>
            <div><h3 class="section-title text-white h5 mb-1">Do Not Ignore a Recorded Notice or Scheduled Sale Date</h3><p class="mini-text mb-0 text-white-50">Deadlines can change quickly. Confirm the current status with the trustee and seek timely advice.</p></div>
        </div>
        <div class="col-md-4 bg-navy p-3 d-flex align-items-center"><a class="btn btn-outline-light btn-sm rounded-0 w-100" href="#firms">Review Attorney Firms</a></div>
        <div class="col-md-8 bg-green text-white d-flex align-items-center gap-3 p-3">
            <i class="bi bi-scale fs-1"></i>
            <div><h3 class="section-title text-white h5 mb-1">Directory Limited to 50 Participating Law Firms</h3><p class="mini-text mb-0 text-white-50">Find law firms handling foreclosure-related matters throughout Los Angeles County.</p></div>
        </div>
        <div class="col-md-4 bg-green p-3 d-flex align-items-center"><a class="btn btn-outline-light btn-sm rounded-0 w-100" href="#contact">View Attorney Firms</a></div>
    </div>
</section>

<section class="container page-wrap py-3" id="firms">
    <h2 class="section-title h5 text-center mb-3">Participating Los Angeles Foreclosure Law Firms</h2>
    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3">
        @foreach($firms as $index => [$name,$city,$attorney,$services])
            <div class="col">
                <article class="card firm-card rounded-0 h-100 shadow-light overflow-hidden">
                    <div class="row g-0 h-100">
                        <div class="col-sm-4"><img class="firm-photo w-100" src="https://images.unsplash.com/photo-{{ $index % 3 === 0 ? '1560250097-0b93528c311a' : ($index % 3 === 1 ? '1573496359142-b8d87734a5a2' : '1568602471122-7832951cc4c5') }}?auto=format&fit=crop&w=350&q=80" alt="{{$name}}"></div>
                        <div class="col-sm-8">
                            <div class="card-body p-3 d-flex flex-column h-100">
                                <h3 class="h5 fw-bold text-navy mb-2">{{$name}}</h3>
                                <div class="d-flex flex-wrap gap-3 text-secondary small mb-3">
                                    <span><i class="bi bi-geo-alt text-green me-1"></i>{{$city}}</span>
                                    <span><i class="bi bi-person-badge text-green me-1"></i>{{$attorney}}</span>
                                </div>
                                <div class="d-flex flex-wrap gap-2 mb-3">
                                    @foreach($services as $service)
                                        <span class="badge text-bg-light border border-soft rounded-0 fw-semibold text-navy">{{$service}}</span>
                                    @endforeach
                                </div>
                                <a class="btn btn-outline-navy btn-sm rounded-0 align-self-start px-3 mt-auto" href="#contact">View Firm Profile</a>
                            </div>
                        </div>
                    </div>
                </article>
            </div>
        @endforeach
    </div>
    <div class="text-center mt-4 border-top border-soft pt-3">
        <p class="small text-secondary mb-2">Showing <b class="text-navy">1-12</b> of <b class="text-navy">12</b> firms <span class="text-nowrap">(up to 50)</span></p>
        <nav aria-label="Firm pagination">
            <ul class="pagination pagination-sm justify-content-center mb-0">
                <li class="page-item disabled"><span class="page-link rounded-0">Previous</span></li>
                <li class="page-item active" aria-current="page"><span class="page-link">1</span></li>
                <li class="page-item"><a class="page-link" href="#firms">2</a></li>
                <li class="page-item"><a class="page-link" href="#firms">3</a></li>
                <li class="page-item"><a class="page-link" href="#firms">4</a></li>
                <li class="page-item"><a class="page-link" href="#firms">5</a></li>
                <li class="page-item"><a class="page-link rounded-0" href="#firms">Next</a></li>
            </ul>
        </nav>
    </div>
</section>

<section class="container page-wrap py-3" id="how">
    <div class="text-center mb-4"><a class="btn btn-navy rounded-0 px-4 py-2" href="#firms">View All Attorney Firms</a></div>
    <h2 class="section-title h5 text-center mb-3">How the Directory Inquiry Works</h2>
    <div class="row row-cols-1 row-cols-md-3 g-3 text-center">
        @foreach([['Choose the Firm or Firms','Select the participating firms you would like to contact.','1','clipboard-check'],['Submit Your Inquiry','Share the details about your situation. You decide which participating firms receive your information.','2','arrow-right-circle'],['Selected Firms May Contact You','Firms you selected may contact you directly to discuss your matter.','3','people']] as [$title,$copy,$num,$icon])
            <div class="col">
                <div class="d-flex align-items-center justify-content-center gap-3">
                    <i class="bi bi-{{$icon}} fs-1 text-green"></i><span class="badge rounded-circle bg-green">{{$num}}</span>
                </div>
                <h3 class="h6 fw-bold text-navy mt-2">{{$title}}</h3>
                <p class="micro-text text-secondary mb-0">{{$copy}}</p>
            </div>
        @endforeach
    </div>
</section>

<section class="container page-wrap py-3" id="resources">
    <h2 class="section-title h5 text-center mb-3">Explore Foreclosure Information</h2>
    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3">
        @foreach($resources as [$title,$copy])
            <div class="col">
                <article class="card rounded-0 h-100">
                    <div class="card-body p-3">
                        <h3 class="h6 fw-bold text-navy">{{$title}}</h3>
                        <p class="mini-text text-secondary mb-0">{{$copy}}</p>
                    </div>
                </article>
            </div>
        @endforeach
    </div>
    <div class="text-center mt-4">
        <a class="btn btn-navy rounded-0 px-4 py-2" href="#contact">View All Foreclosure Resources</a>
    </div>
</section>

<section class="container page-wrap py-3">
    <div class="row g-3">
        <div class="col-lg-6">
            <div class="bg-navy text-white h-100 p-4 d-flex gap-3 align-items-center">
                <i class="bi bi-house-heart display-5"></i>
                <div>
                    <h2 class="section-title text-white h5">Free HUD-Approved Housing Counseling</h2>
                    <p class="mini-text text-white-50">HUD-approved housing counselors may help you understand your options.</p>
                    <div class="d-flex flex-wrap gap-2"><a class="btn btn-outline-light btn-sm rounded-0" href="#contact">Find a HUD-Approved Counselor</a><a class="btn btn-outline-light btn-sm rounded-0" href="#resources">View California Court Self-Help</a></div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="bg-warning-subtle h-100 p-4 d-flex gap-3 align-items-center">
                <i class="bi bi-exclamation-triangle display-5 text-warning"></i>
                <div>
                    <h2 class="section-title h5">Avoid Foreclosure Rescue Scams</h2>
                    <p class="mini-text mb-2">Be wary of upfront fees, promises to stop or guarantee relief, or requests to make checks to third parties.</p>
                    <div class="d-flex gap-4 fw-bold micro-text"><span>HUD</span><span>CFPB</span><span>California Courts</span></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container page-wrap py-3">
    <h2 class="section-title h6 text-center mb-3">Serving Communities Across Los Angeles County</h2>
    <div class="row row-cols-3 row-cols-md-6 row-cols-xl-12 g-2">
        @foreach($cities as $city)
            <div class="col"><span class="d-block border border-soft bg-white text-center micro-text fw-semibold py-2">{{$city}}</span></div>
        @endforeach
    </div>
</section>

<section class="container page-wrap py-3">
    <h2 class="section-title h6 text-center mb-3">Documents to Gather Speaking with a Firm</h2>
    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-6 g-2">
        @foreach($docs as [$title,$icon])
            <div class="col"><div class="border border-soft bg-white text-center p-3 h-100"><i class="bi bi-{{$icon}} text-navy fs-4"></i><b class="d-block micro-text lh-sm mt-2">{{$title}}</b></div></div>
        @endforeach
    </div>
</section>

<section class="container page-wrap py-3" id="contact">
    <h2 class="section-title h5 text-center mb-3">Submit a Foreclosure Inquiry</h2>
    <form class="row g-3 align-items-start">
        <div class="col-lg-7">
            <div class="row g-3">
                @foreach([['Notice Received','Select notice type','select'],['Scheduled Sale Date','Enter date','text'],['Lender or Servicer','Enter lender or servicer','text'],['Property City','Enter city','text'],['First Name','Enter first name','text'],['Last Name','Enter last name','text'],['Foreclosure Stage','Select stage','select'],['Email Address','Enter email','email'],['Phone Number','Enter phone number','tel']] as [$label,$placeholder,$type])
                    <div class="col-md-4">
                        <label class="form-label micro-text fw-bold">{{$label}}</label>
                        @if($type === 'select')
                            <select class="form-select form-select-sm rounded-0"><option>{{$placeholder}}</option></select>
                        @else
                            <input class="form-control form-control-sm rounded-0" type="{{$type}}" placeholder="{{$placeholder}}">
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
        <div class="col-lg-5">
            <label class="form-label micro-text fw-bold">Brief Description</label>
            <textarea class="form-control rounded-0 mini-text" rows="5" placeholder="Describe your situation (optional)"></textarea>
            <p class="micro-text text-secondary mt-2 mb-0">PDF, DOC, DOCX, JPG, PNG. Max 10MB each.</p>
        </div>
        <div class="col-12">
            <div class="alert alert-warning rounded-0 border-0 mini-text d-flex gap-3 mb-0">
                <i class="bi bi-exclamation-triangle-fill text-warning fs-3"></i>
                <span>Submitting an inquiry does not create an attorney-client relationship and does not guarantee desired results. Timelines and outcomes vary through court procedures and case facts.</span>
            </div>
        </div>
        <div class="col-12 text-center">
            <button class="btn btn-navy rounded-0 px-5 py-2" type="submit">Submit Foreclosure Inquiry</button>
            <p class="small text-secondary mt-2 mb-0"><i class="bi bi-lock-fill text-green"></i> Your information is handled confidentially.</p>
        </div>
    </form>
</section>

<section class="container page-wrap py-3 pb-5" id="faq">
    <h2 class="section-title h5 text-center mb-1">Frequently Asked Questions</h2>
    <p class="micro-text text-center text-secondary">Answers link to official sources.</p>
    <div class="accordion accordion-flush border-top border-soft" id="faqList">
        @foreach($faqs as $index => $q)
            <div class="accordion-item">
                <h3 class="accordion-header">
                    <button class="accordion-button collapsed px-0 py-2 mini-text fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#answer-{{$index}}">{{$q}}</button>
                </h3>
                <div id="answer-{{$index}}" class="accordion-collapse collapse" data-bs-parent="#faqList">
                    <div class="accordion-body px-0 mini-text text-secondary">Every foreclosure matter depends on the notice, trustee records, loan history, deadlines, and applicable law. Review official records and speak with qualified counsel.</div>
                </div>
            </div>
        @endforeach
    </div>
</section>

<footer class="bg-navy text-white pt-4 pb-3">
    <div class="container page-wrap">
        <div class="row g-4 align-items-start">
            <div class="col-lg-4">
                <img class="footer-logo mb-2" src="{{ asset('images/logo.jpg') }}" alt="LAForeclosureAttorneys.com">
                <p class="micro-text text-white-50 mb-0">LAForeclosureAttorneys.com is a directory advertising attorney information in general and legal topics.</p>
            </div>
            <div class="col-6 col-lg-2">
                <h2 class="h6 fw-bold">Attorney Firms</h2>
                <a class="d-block text-white-50 text-decoration-none micro-text" href="#firms">Find Law Firms</a>
                <a class="d-block text-white-50 text-decoration-none micro-text" href="#contact">Privacy Policy</a>
            </div>
            <div class="col-6 col-lg-2">
                <h2 class="h6 fw-bold">Foreclosure Process</h2>
                <a class="d-block text-white-50 text-decoration-none micro-text" href="#notices">Notices Explained</a>
                <a class="d-block text-white-50 text-decoration-none micro-text" href="#resources">Documents</a>
            </div>
            <div class="col-6 col-lg-2">
                <h2 class="h6 fw-bold">Resources</h2>
                <a class="d-block text-white-50 text-decoration-none micro-text" href="#resources">Accountability</a>
                <a class="d-block text-white-50 text-decoration-none micro-text" href="#how">How It Works</a>
            </div>
            <div class="col-6 col-lg-2">
                <h2 class="h6 fw-bold">How It Works</h2>
                <a class="d-block text-white-50 text-decoration-none micro-text" href="#contact">Contact</a>
            </div>
        </div>
        <div class="border-top border-light border-opacity-25 text-center micro-text text-white-50 mt-4 pt-3">&copy; {{ date('Y') }} LA Foreclosure Attorneys. All rights reserved.</div>
    </div>
</footer>
@endsection
