@extends('layouts.app')

@section('title', 'Contact Me')

@section('content')
<h1>Contact Me</h1>

<div id="success-msg" style="color: green;"></div>

<form id="contactForm">
    @csrf

    <input type="text" name="name" placeholder="Name">
    <div class="error" id="name_error" style="color:red;"></div>
    <br>

    <input type="email" name="email" placeholder="Email">
    <div class="error" id="email_error" style="color:red;"></div>
    <br>

    <textarea name="message" placeholder="Message"></textarea>
    <div class="error" id="message_error" style="color:red;"></div>
    <br>

    <button type="submit">Send</button>
</form>
@endsection

@section('scripts')
<script>
$('#contactForm').submit(function(e){
    e.preventDefault();

    $('.error').text('');
    $('#success-msg').text('');

    $.ajax({
        url: "{{ route('contact.store') }}",
        type: "POST",
        data: $(this).serialize(),

        success: function(response){
            $('#success-msg').text(response.success);
            $('#contactForm')[0].reset();
        },

        error: function(xhr){
            if (xhr.status === 422) {
                let errors = xhr.responseJSON.errors;

                $('#name_error').text(errors.name?.[0]);
                $('#email_error').text(errors.email?.[0]);
                $('#message_error').text(errors.message?.[0]);
            }
        }
    });
});
</script>
@endsection
