<section class="block" id="contact" aria-labelledby="contact-title" style="padding-top:0">
    <div class="wrap">
        <div class="contact">
            <div class="left">
                <p class="eyebrow">Let’s work together</p>
                <h2 id="contact-title">Have a project in mind?</h2>
                <p>Whether you need a website, a practical web system, or want to collaborate, I’d be happy to hear from you.</p>
                <a class="email-link" href="mailto:voncedricmiranda@gmail.com">voncedricmiranda@gmail.com <span aria-hidden="true">↗</span></a>
                <p class="contact-note">Available for freelance work, internships, collaborations, and project opportunities.</p>
            </div>
            <form class="contact-form" method="POST" action="{{ route('contact.store') }}#contact">
                @csrf
                @if (session('contact_sent'))
                    <p class="form-status success" role="status">{{ session('contact_sent') }}</p>
                @endif
                @error('contact')
                    <p class="form-status error" role="alert">{{ $message }}</p>
                @enderror
                <div class="field-grid">
                    <label class="field" for="contact-name">Full name
                        <input id="contact-name" name="name" type="text" value="{{ old('name') }}" placeholder="Enter your name" autocomplete="name" maxlength="120" required @if ($errors->has('name')) aria-invalid="true" aria-describedby="contact-name-error" @endif>
                        @error('name')<span class="field-error" id="contact-name-error">{{ $message }}</span>@enderror
                    </label>
                    <label class="field" for="contact-email">Email address
                        <input id="contact-email" name="email" type="email" value="{{ old('email') }}" placeholder="you@example.com" autocomplete="email" maxlength="254" required @if ($errors->has('email')) aria-invalid="true" aria-describedby="contact-email-error" @endif>
                        @error('email')<span class="field-error" id="contact-email-error">{{ $message }}</span>@enderror
                    </label>
                    <label class="field full" for="contact-company">Company <span class="status">(optional)</span>
                        <input id="contact-company" name="company" type="text" value="{{ old('company') }}" placeholder="Company or organization" autocomplete="organization" maxlength="160" @if ($errors->has('company')) aria-invalid="true" aria-describedby="contact-company-error" @endif>
                        @error('company')<span class="field-error" id="contact-company-error">{{ $message }}</span>@enderror
                    </label>
                    <label class="field full" for="contact-message">What can I help you with?
                        <textarea id="contact-message" name="message" rows="5" placeholder="Tell me about your project or opportunity..." maxlength="5000" required @if ($errors->has('message')) aria-invalid="true" aria-describedby="contact-message-error" @endif>{{ old('message') }}</textarea>
                        @error('message')<span class="field-error" id="contact-message-error">{{ $message }}</span>@enderror
                    </label>
                </div>
                <button class="btn primary" type="submit">Send message <span aria-hidden="true">→</span></button>
            </form>
        </div>
    </div>
</section>
