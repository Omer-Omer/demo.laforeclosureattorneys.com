@extends('frontend.layouts.master')
@section('title','LA Foreclosure Attorneys | Know Your Legal Options')
@section('meta_description','Clear California foreclosure information and access to Los Angeles foreclosure attorneys.')
@php
$notices=[['file-earmark-text','Notice of Default','Your lender records this notice when your loan is seriously delinquent.'],['calendar3','Notice of Trustee’s Sale','This notice sets a date when your property may be sold at a trustee’s sale.'],['envelope','Other Mortgage or Servicing Notice','Includes payoff demands, account changes, or other important communications.']];
$reviews=[['clock','Notice and Timeline Review','Confirm that required notices were properly prepared, recorded, and served on time.'],['file-earmark-search','Loan Servicing Errors','Identify mistakes in billing, payments, applied credits, and account management.'],['arrow-left-right','Dual Tracking Concerns','Determine whether foreclosure proceeded while a modification was under review.'],['scales','Wrongful Foreclosure Claims','Evaluate potential claims for statutory violations or abuse of the process.'],['bank','Bankruptcy Considerations','Understand how bankruptcy may affect the foreclosure timeline and your options.'],['house','Title, Lien, and Ownership Issues','Address disputes involving title defects, liens, or ownership complications.']];
$lawyers=[['Alicia M. Herrera','Herrera Law Group','Los Angeles','1551836022-d5d88e9218df'],['Brian K. Park','Park Legal Group','Burbank','1560250097-0b93528c311a'],['Carmen L. Rodriguez','Rodriguez Law Firm','Long Beach','1580489944761-15a19d654956'],['Daniel J. Kim','Kim & Associates','Pasadena','1568602471122-7832951cc4c5'],['Erin M. Sullivan','Sullivan Legal, PC','Santa Monica','1573496359142-b8d87734a5a2']];
@endphp
@section('page_css')
<style>
.site-header,.card,.accordion-item,.form-control{border-color:var(--line)!important}.topline{background:var(--navy);color:#fff;font-size:.875rem;letter-spacing:.04em}.brand img{width:min(305px,68vw);max-height:78px;object-fit:contain}.brand-fallback{font-family:Georgia,serif;color:var(--navy)}.navbar-nav .nav-link{font-size:.95rem;font-weight:600;color:var(--ink);letter-spacing:.01em}.helpbar a{min-height:70px;color:var(--ink)}.helpbar i,.text-brand{color:var(--green)}.bg-navy{background:var(--navy)}.text-navy{color:var(--navy)}.btn-navy{--bs-btn-bg:var(--navy);--bs-btn-border-color:var(--navy);--bs-btn-color:#fff;--bs-btn-hover-bg:#0b3959;--bs-btn-hover-border-color:#0b3959;--bs-btn-hover-color:#fff}.btn-outline-navy{--bs-btn-color:var(--navy);--bs-btn-border-color:#9ba6a7;--bs-btn-hover-bg:var(--navy);--bs-btn-hover-border-color:var(--navy);--bs-btn-hover-color:#fff}.section-pad{padding-block:3.5rem}.section-title{font-family:Georgia,serif;color:#09273d}.section-title.text-center:after{display:block;width:48px;height:2px;margin:14px auto 0;background:var(--green);content:""}.hero{min-height:430px;background:linear-gradient(90deg,#fffffff7 0%,#ffffffdf 42%,#ffffff22 70%),url('{{asset('images/socal/hero-la.jpg')}}') center/cover}.hero h1{font-family:Georgia,serif;font-weight:700;line-height:.98;letter-spacing:-.02em;color:#09273d}.hero-copy{max-width:650px}.notice-intro:after,.sequence-copy h2:after{display:block;width:58px;height:2px;background:var(--green);content:"";margin-top:18px}.notice-card i,.review-card i,.process-item i{font-size:2.35rem}.timeline{counter-reset:step}.timeline-item{position:relative;counter-increment:step;padding-left:3.25rem}.timeline-item:before{position:absolute;left:0;top:.1rem;width:2rem;height:2rem;border-radius:50%;display:grid;place-items:center;background:var(--green);color:#fff;font-size:.85rem;font-weight:700;content:counter(step)}.timeline-item:not(:last-child):after{position:absolute;left:.98rem;top:2.1rem;width:1px;height:calc(100% - 1.6rem);background:#b5c5b8;content:""}.article-img{height:150px;object-fit:cover}.attorney-img{height:180px;object-fit:cover;object-position:center top}.process-item:not(:last-child):after{position:absolute;top:2rem;right:-3rem;width:6rem;border-top:1px dashed #799085;content:""}.site-footer{background:var(--navy);color:#dbe5e8;font-size:.875rem}
@media(max-width:991.98px){.hero{background:linear-gradient(90deg,#fffffff4,#ffffffb8),url('{{asset('images/socal/hero-la.jpg')}}') 62%/cover}.process-item:not(:last-child):after{display:none}}
@media(max-width:575.98px){.section-pad{padding-block:2.5rem}.hero{min-height:500px}.topline{font-size:.8rem}.helpbar a{min-height:auto}.article-img{height:170px}.attorney-img{height:165px}}
</style>
@endsection
@section('content')
<section class="hero d-flex align-items-center">
    <div class="container">
        <div class="hero-copy py-5">
            <h1 class="display-4 mb-4">Facing Foreclosure in Los Angeles? Know the Process. Understand Your Legal Options.</h1>
            <p class="lead fs-6 text-secondary col-lg-8">Review clear California foreclosure information and connect with local attorneys who handle foreclosure-related matters.</p>
            <div class="d-flex flex-column flex-sm-row gap-3 mt-4">
                <a class="btn btn-navy rounded-0 px-4 py-2" href="#contact">Review My Situation</a>
                <a class="btn btn-outline-navy rounded-0 px-4 py-2" href="#process">Learn the Foreclosure Process</a>
            </div>
        </div>
    </div>
</section>

<section class="container" id="notices">
    <div class="row g-0 border-bottom">
        <div class="col-lg-3 p-4 ps-lg-0 notice-intro">
            <h2 class="section-title text-start h2 mb-0">Start With the Notice You Received</h2>
        </div>
        @foreach($notices as [$icon,$title,$copy])
            <article class="col-md-4 col-lg-3 p-4 text-center border-start notice-card">
                <i class="bi bi-{{$icon}} text-brand"></i>
                <h3 class="section-title h5 mt-3 mb-2">{{$title}}</h3>
                <p class="small text-secondary lh-base mb-4">{{$copy}}</p>
                <a class="btn btn-outline-navy rounded-0 btn-sm w-100" href="#contact">Learn What It Means</a>
            </article>
        @endforeach
    </div>
</section>

<section class="bg-white" id="process">
    <div class="container-fluid px-0">
        <div class="row g-0">
            <div class="col-lg-5 bg-navy text-white p-4 p-lg-5 sequence-copy">
                <h2 class="section-title text-white h1 mb-4">California Foreclosure:<br>The General Sequence</h2>
                <p class="text-white-50 lh-lg">While every case is different, most nonjudicial foreclosures in California follow these general steps.</p>
                <p class="fst-italic fs-5 text-white-50 mb-0">This is general information. Your dates and rights may be different.</p>
            </div>
            <div class="col-lg-7 p-4 p-lg-5">
                <div class="timeline">
                    @foreach([['Mortgage Payments Missed','Borrower falls behind on mortgage payments.'],['Notice of Default','Lender records a notice of default with the county.'],['Statutory Waiting Period','Minimum three months must pass after the notice of default.'],['Notice of Trustee’s Sale','Trustee records a notice of trustee’s sale and sets a sale date.'],['Trustee’s Sale','Property is sold at public auction on the scheduled sale date.']] as [$title,$copy])
                        <div class="timeline-item pb-4">
                            <h3 class="section-title h5 mb-1">{{$title}}</h3>
                            <p class="small text-secondary mb-0">{{$copy}}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container section-pad" id="about">
    <h2 class="section-title text-center mb-4">Foreclosure Matters an Attorney Can Review</h2>
    <div class="row g-3">
        @foreach($reviews as [$icon,$title,$copy])
            <div class="col-md-6 col-lg-4">
                <article class="card rounded-0 h-100 shadow-sm">
                    <div class="card-body d-flex gap-3">
                        <i class="bi bi-{{$icon}} text-brand"></i>
                        <div>
                            <h3 class="section-title h6 mb-2">{{$title}}</h3>
                            <p class="small text-secondary lh-base mb-0">{{$copy}}</p>
                        </div>
                    </div>
                </article>
            </div>
        @endforeach
    </div>
</section>

<section class="container-fluid px-0">
    <div class="row g-0">
        <div class="col-lg-6">
            <img class="w-100 h-100 object-fit-cover" src="{{asset('images/socal/hero-la.jpg')}}" alt="Los Angeles neighborhood skyline">
        </div>
        <div class="col-lg-6 bg-navy text-white p-4 p-lg-5">
            <h2 class="section-title text-white h2">Do Not Ignore a Recorded Notice<br>or Scheduled Sale Date</h2>
            <p class="text-white-50 lh-lg mt-4">Taking early and informed action can help you understand your rights and options. Speak with a foreclosure attorney about your situation before important deadlines pass.</p>
            <p class="fst-italic text-white-50 mb-0">Timely legal review is important. Outcomes depend on the facts of your case and the law.</p>
        </div>
    </div>
</section>

<section class="container section-pad" id="resources">
    <h2 class="section-title text-center mb-4">Explore Foreclosure Information</h2>
    <div class="row g-4">
        @foreach([['tax.jpg','What a Notice of Default Means','Learn what triggers a notice of default and how it affects your mortgage.'],['banquet.jpg','Understanding the Notice of Trustee’s Sale','See how a sale date is set and what the notice includes.'],['auto-repair.jpg','Questions to Ask Before a Scheduled Sale','Key questions to discuss with an attorney before the sale date.']] as [$img,$title,$copy])
            <div class="col-md-4">
                <article class="card rounded-0 h-100 shadow-sm">
                    <img class="card-img-top rounded-0 article-img" src="{{asset('images/socal/'.$img)}}" alt="">
                    <div class="card-body">
                        <h3 class="section-title h5">{{$title}}</h3>
                        <p class="small text-secondary lh-base">{{$copy}}</p>
                        <a class="link-underline link-underline-opacity-0 fw-semibold small text-navy" href="#contact">Read Article <i class="bi bi-arrow-right"></i></a>
                    </div>
                </article>
            </div>
        @endforeach
    </div>
</section>

<section class="container section-pad pt-0" id="attorneys">
    <h2 class="section-title text-center mb-4">Connect With Los Angeles Foreclosure Attorneys</h2>
    <div class="row row-cols-2 row-cols-md-3 row-cols-xl-5 g-4">
        @foreach($lawyers as [$name,$firm,$city,$img])
            <div class="col">
                <article class="card rounded-0 h-100 text-center shadow-sm">
                    <img class="card-img-top rounded-0 attorney-img" src="https://images.unsplash.com/photo-{{$img}}?auto=format&fit=crop&w=400&q=80" alt="{{$name}}">
                    <div class="card-body">
                        <h3 class="section-title h6 mb-1">{{$name}}</h3>
                        <p class="small text-secondary mb-3">{{$firm}}<br>{{$city}}</p>
                        <a class="btn btn-outline-navy rounded-0 btn-sm" href="#contact">View Profile</a>
                    </div>
                </article>
            </div>
        @endforeach
    </div>
</section>

<section class="section-pad bg-white border-top border-bottom">
    <div class="container">
        <h2 class="section-title text-center mb-4">Submit One Confidential Inquiry</h2>
        <div class="row g-4 justify-content-center">
            @foreach([['file-earmark-pencil','Share Key Details','Provide basic information about your property and notices.'],['shield-lock','Inquiry Sent Securely','Your inquiry is sent to attorneys who focus on foreclosure matters.'],['people','Participating Attorneys May Contact You','Attorneys may contact you to discuss your situation.']] as [$icon,$title,$copy])
                <div class="col-md-4 position-relative process-item text-center px-lg-4">
                    <i class="bi bi-{{$icon}} text-brand"></i>
                    <h3 class="section-title h6 mt-2">{{$title}}</h3>
                    <p class="small text-secondary mb-0">{{$copy}}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="container section-pad">
    <div class="row g-5">
        <div class="col-lg-6" id="faq">
            <h2 class="section-title text-center mb-4">Frequently Asked Questions</h2>
            <div class="accordion accordion-flush" id="faqAccordion">
                @foreach(['How does foreclosure work in California?','How long does the foreclosure process take?','Can I stop a foreclosure in Los Angeles County?','What happens if my home is sold at foreclosure?','Will foreclosure show up on my credit report?'] as $index => $q)
                    <div class="accordion-item bg-transparent">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed bg-transparent px-0 fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq-{{$index}}">
                                {{$q}}
                            </button>
                        </h3>
                        <div id="faq-{{$index}}" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body px-0 small text-secondary">
                                Every situation is different. An attorney can review your documents, dates, and legal options.
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="col-lg-6">
            <h2 class="section-title text-center mb-4">Serving Communities Across Los Angeles County</h2>
            <div class="row row-cols-2 row-cols-sm-3 row-cols-xl-4 g-2">
                @foreach(['Los Angeles','Long Beach','Pasadena','Glendale','Burbank','Torrance','Santa Monica','Inglewood','Downey','Pomona','Lancaster','West Covina'] as $city)
                    <div class="col"><span class="d-block bg-white border text-center small fw-semibold py-2 px-2">{{$city}}</span></div>
                @endforeach
            </div>
        </div>
    </div>

    <form class="bg-white border shadow-sm p-4 p-lg-5 mt-5" id="contact">
        <h2 class="section-title text-center mb-4">Tell Us About Your Foreclosure Situation</h2>
        <div class="row g-3">
            @foreach([['Type of Notice You Received','Select notice type'],['Sale Date (if any)','MM/DD/YYYY'],['Lender or Servicer','Enter lender or servicer'],['Property City','Enter property city'],['First Name','Enter your first name'],['Last Name','Enter your last name'],['Email Address','Enter your email address'],['Phone Number','Enter your phone number'],['Best Time to Contact','Select time']] as [$label,$placeholder])
                <div class="col-md-6 col-lg-4">
                    <label class="form-label small fw-semibold">{{$label}}</label>
                    <input class="form-control form-control-sm rounded-0" type="text" placeholder="{{$placeholder}}">
                </div>
            @endforeach
        </div>
        <button class="btn btn-navy rounded-0 d-flex justify-content-center mx-auto px-5 mt-4" type="submit">Submit One Confidential Inquiry</button>
        <p class="small text-secondary text-center mt-3 mb-0"><i class="bi bi-lock-fill"></i> Your information is kept confidential and shared only with attorneys who handle foreclosure matters.</p>
    </form>
</section>
@endsection
