@extends('front.layouts.app')

@section('content')
    <section class="section-5 pt-3 pb-3 mb-3 bg-white">
        <div class="container">
            <div class="light-font">
                <ol class="breadcrumb primary-color mb-0">
                    <li class="breadcrumb-item"><a class="white-text" href="{{ route('front.home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('front.page', $page->slug) }}">{{ $page->name }}</a></li>
                </ol>
            </div>
        </div>
    </section>

    @include('admin.message')

    @if($page->slug == 'contact-us')
        <section class="section-10">
            <div class="container">
                <div class="section-title mt-5">
                    <h2>{{ $page->name }}</h2>
                </div>
            </div>
        </section>

        <section class="mb-5">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 mt-3 pe-lg-5">
                        {!! $page->content !!}
                    </div>

                    <div class="col-md-6">
                        <div class="alert alert-success d-none" id="contact-success-box"></div>

                        <form class="shake" role="form" method="post" id="contactForm" name="contactForm">
                            @csrf
                            <div class="mb-3">
                                <label class="mb-2" for="name">Name</label>
                                <input class="form-control" id="name" type="text" name="name" data-error="Please enter your name">
                                <p class="help-block with-errors"></p>
                            </div>

                            <div class="mb-3">
                                <label class="mb-2" for="email">Email</label>
                                <input class="form-control" id="email" type="email" name="email" data-error="Please enter your Email">
                                <p class="help-block with-errors"></p>
                            </div>

                            <div class="mb-3">
                                <label class="mb-2" for="subject">Subject</label>
                                <input class="form-control" id="subject" type="text" name="subject" data-error="Please enter your message subject">
                                <p class="help-block with-errors"></p>
                            </div>

                            <div class="mb-3">
                                <label for="message" class="mb-2">Message</label>
                                <textarea class="form-control" rows="3" id="message" name="message" data-error="Write your message"></textarea>
                                <p class="help-block with-errors"></p>
                            </div>

                            <div class="form-submit">
                                <button class="btn btn-dark" type="submit" id="form-submit">
                                    <i class="material-icons mdi mdi-message-outline"></i> Send Message
                                </button>
                                <div id="msgSubmit" class="h3 text-center hidden"></div>
                                <div class="clearfix"></div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    @else
        <section class="section-10">
            <div class="container">
                <h1 class="my-3">{{ $page->name }}</h1>
                <div class="content">
                    {!! $page->content !!}
                </div>
            </div>
        </section>
    @endif
@endsection

@section('customJs')
<script>
    $('#contactForm').submit(function(e) {
        e.preventDefault();
        $("#form-submit").prop('disabled', true);

        $.ajax({
            url: "{{ route('front.sendContactEmail') }}",
            method: "POST",
            data: $(this).serializeArray(),
            dataType: "json",
            success: function(response) {
                $("#form-submit").prop('disabled', false);

                if (response.status == true) {

                    window.location.href = "{{ route('front.page', $page->slug) }}";

                    // Reset errors styling
                    $('#name').removeClass('is-invalid')
                        .siblings('p.help-block').removeClass('invalid-feedback').html('');

                    $('#email').removeClass('is-invalid')
                        .siblings('p.help-block').removeClass('invalid-feedback').html('');

                    $('#subject').removeClass('is-invalid')
                        .siblings('p.help-block').removeClass('invalid-feedback').html('');

                    $('#message').removeClass('is-invalid')
                        .siblings('p.help-block').removeClass('invalid-feedback').html('');
                } else {
                    var errors = response.errors;

                    // Name validation styling logic
                    if (errors.name) {
                        $('#name').addClass('is-invalid')
                            .siblings('p.help-block').addClass('invalid-feedback').html(errors.name[0]);
                    } else {
                        $('#name').removeClass('is-invalid')
                            .siblings('p.help-block').removeClass('invalid-feedback').html('');
                    }

                    // Email validation styling logic
                    if (errors.email) {
                        $('#email').addClass('is-invalid')
                            .siblings('p.help-block').addClass('invalid-feedback').html(errors.email[0]);
                    } else {
                        $('#email').removeClass('is-invalid')
                            .siblings('p.help-block').removeClass('invalid-feedback').html('');
                    }

                    // Subject validation styling logic
                    if (errors.subject) {
                        $('#subject').addClass('is-invalid')
                            .siblings('p.help-block').addClass('invalid-feedback').html(errors.subject[0]);
                    } else {
                        $('#subject').removeClass('is-invalid')
                            .siblings('p.help-block').removeClass('invalid-feedback').html('');
                    }

                    // Message validation styling logic
                    if (errors.message) {
                        $('#message').addClass('is-invalid')
                            .siblings('p.help-block').addClass('invalid-feedback').html(errors.message[0]);
                    } else {
                        $('#message').removeClass('is-invalid')
                            .siblings('p.help-block').removeClass('invalid-feedback').html('');
                    }
                }
            },
            error: function(jqXHR) {
                $("#form-submit").prop('disabled', false);
                console.log("An processing error occurred.");
            }
        });
    });
</script>
@endsection
