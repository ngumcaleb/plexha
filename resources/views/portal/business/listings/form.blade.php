<x-layout.portal portal="business" :title="$listing ? 'Edit listing' : 'Create listing'">
    <div class="section-head"><div><span class="eyebrow">Share with students</span><h2>{{ $listing ? 'Edit your listing' : 'Create a listing' }}</h2><p class="muted">Listings are reviewed before they appear publicly. Required fields are marked.</p></div><a href="{{ route('business.listings.index') }}" class="btn btn--secondary btn--sm">Cancel</a></div>
    @if ($listing?->rejection_reason)<div class="alert alert--warning" style="margin-bottom:20px"><strong>Review note</strong><p>{{ $listing->rejection_reason }}</p></div>@endif
        <form method="POST" action="{{ $listing ? route('business.listings.update', $listing->id) : route('business.listings.store') }}" enctype="multipart/form-data" class="card portal-form-card stack business-listing-form">
        @csrf @if ($listing) @method('PATCH') @endif
        <div class="grid grid--2"><x-ui.field label="Listing type" name="type" type="select" :required="true" :options="$types" :value="$listing?->type->value" /><x-ui.field label="Category" name="category_id" type="select" :required="true" :options="$categories" :value="$listing?->category_id" /><x-ui.field label="Title" name="title" :required="true" :value="$listing?->title" /><x-ui.field label="Location" name="location" :value="$listing?->location" placeholder="e.g. Molyko, Buea" /></div>
        <x-ui.field label="Description" name="description" type="textarea" :required="true" :value="$listing?->description" help="At least 20 characters. Clearly explain the offer or opportunity." />
        <div class="field"><label class="label" for="media">Photos</label><input class="input" id="media" name="media[]" type="file" multiple accept="image/jpeg,.jfif,image/png,image/webp"><span class="small muted">Up to 4 JPG, JPEG, JFIF, PNG or WEBP images, 4 MB each. Uploading replaces the current image set.</span>@error('media')<span class="error-text">{{ $message }}</span>@enderror @if ($listing?->media)<div class="row">@foreach ($listing->media as $image)<img class="portal-listing-thumb" src="{{ asset('storage/'.$image) }}" alt="Current listing image">@endforeach</div>@endif</div>
        <div class="grid grid--3"><div data-listing-type-fields="offer,opportunity"><x-ui.field label="Start date" name="start_date" type="date" :value="$listing?->start_date?->format('Y-m-d')" /></div><div data-listing-type-fields="offer"><x-ui.field label="Offer end date" name="end_date" type="date" :value="$listing?->end_date?->format('Y-m-d')" /></div><div data-listing-type-fields="opportunity"><x-ui.field label="Application deadline" name="deadline" type="date" :value="$listing?->deadline?->format('Y-m-d')" /></div></div>
        <div class="grid grid--2"><div class="field"><label class="label" for="event_date">Event date and time</label><input class="input" id="event_date" name="event_date" type="datetime-local" value="{{ old('event_date', $listing?->event_date?->format('Y-m-d\TH:i')) }}"><span class="small muted">Required for events.</span>@error('event_date')<span class="error-text">{{ $message }}</span>@enderror</div><x-ui.field label="External website or details URL" name="external_url" type="url" :value="$listing?->external_url" /></div>
        <label class="portal-check" data-listing-type-fields="opportunity"><input type="checkbox" name="is_remote" value="1" @checked(old('is_remote', $listing?->is_remote ?? false))> This opportunity is remote</label>
        <x-ui.field label="Terms and conditions" name="terms" type="textarea" :value="$listing?->terms" />
        <section class="portal-listing-type-panel" data-listing-type-panel="offer"><h3>Offer details</h3><p class="small muted">Choose the benefit and explain how students redeem it.</p><div class="grid grid--2"><x-ui.field label="Discount or benefit" name="offer[discount_type]" type="select" :required="false" :options="$discountTypes" :value="$listing?->offerDetails?->discount_type?->value" /><div data-discount-value><x-ui.field label="Discount value" name="offer[discount_value]" type="number" :value="$listing?->offerDetails?->discount_value" placeholder="e.g. 10 or 2500" /></div><x-ui.field label="Redemption method" name="offer[redemption_method]" type="select" :options="$redemptionMethods" :value="$listing?->offerDetails?->redemption_method?->value" /></div><x-ui.field label="Redemption instructions" name="offer[redemption_instructions]" type="textarea" :value="$listing?->offerDetails?->redemption_instructions" /></section>
        <section class="portal-listing-type-panel" data-listing-type-panel="opportunity"><h3>Opportunity details</h3><p class="small muted">Choose what kind of opportunity this is and how students apply.</p><div class="grid grid--2"><x-ui.field label="Opportunity type" name="opportunity[opportunity_type]" type="select" :options="$opportunityTypes" :value="$listing?->opportunityDetails?->opportunity_type?->value ?? 'other'" /><x-ui.field label="Organisation name" name="opportunity[organisation_name]" :value="$listing?->opportunityDetails?->organisation_name" /><x-ui.field label="Application method" name="opportunity[application_method]" type="select" :options="$applicationMethods" :value="$listing?->opportunityDetails?->application_method?->value" /></div>
            <div class="listing-method-fields" data-application-method-fields="plexha"><div class="alert alert--success"><strong>Apply in Plexha</strong><p>Students can submit their details and a tailored application from the listing page. Applications will appear in your business portal.</p></div></div>
            <div class="listing-method-fields" data-application-method-fields="external_link"><x-ui.field label="Application URL" name="opportunity[application_url]" type="url" :value="$listing?->opportunityDetails?->application_url" help="Use the official application page." /></div>
            <div class="listing-method-fields" data-application-method-fields="email"><x-ui.field label="Application email" name="opportunity[application_contact]" type="email" :value="$listing?->opportunityDetails?->application_contact" /></div>
            <div class="listing-method-fields" data-application-method-fields="contact"><x-ui.field label="Application contact" name="opportunity[application_contact]" :value="$listing?->opportunityDetails?->application_contact" placeholder="Phone number or contact details" /></div>
            <div class="listing-method-fields" data-application-method-fields="in_person"><x-ui.field label="Where to apply in person" name="opportunity[application_contact]" :value="$listing?->opportunityDetails?->application_contact" placeholder="Office, address or contact" /></div>
            <x-ui.field label="Eligibility and requirements" name="opportunity[eligibility]" type="textarea" :value="$listing?->opportunityDetails?->eligibility" help="Explain who can apply and what they need." />
        </section>
        @unless ($listing)<label class="portal-check portal-submit-check"><input type="checkbox" name="submit" value="1" @checked(old('submit'))> Submit this listing for review after saving</label>@endunless
        <div class="row"><x-ui.button type="submit">{{ $listing ? 'Save changes' : 'Save listing' }}</x-ui.button><a href="{{ route('business.listings.index') }}" class="btn btn--ghost">Cancel</a></div>
    </form>
    <script>
        (() => {
            const type = document.getElementById('type');
            const panels = document.querySelectorAll('[data-listing-type-panel]');
            const typeFields = document.querySelectorAll('[data-listing-type-fields]');
            const eventDateField = document.getElementById('event_date');
            const method = document.querySelector('[name="opportunity[application_method]"]');
            const methodFields = document.querySelectorAll('[data-application-method-fields]');
            const discountType = document.querySelector('[name="offer[discount_type]"]');
            const discountValue = document.querySelector('[data-discount-value]');
            const toggleFields = (container, active) => {
                container.hidden = !active;
                container.querySelectorAll('input, select, textarea').forEach(field => field.disabled = !active);
            };
            const refresh = () => panels.forEach(panel => {
                const active = panel.dataset.listingTypePanel === type.value;
                panel.hidden = !active;
                panel.querySelectorAll('input, select, textarea').forEach(field => field.disabled = !active);
            });
            const refreshTypeFields = () => typeFields.forEach(field => {
                const applicableTypes = field.dataset.listingTypeFields.split(',');
                toggleFields(field, applicableTypes.includes(type.value));
            });
            const refreshEventDate = () => {
                if (!eventDateField) return;
                const active = type.value === 'event';
                eventDateField.closest('.field').hidden = !active;
                eventDateField.disabled = !active;
            };
            const refreshMethod = () => methodFields.forEach(field => toggleFields(field, type.value === 'opportunity' && field.dataset.applicationMethodFields === method.value));
            const refreshDiscount = () => toggleFields(discountValue, type.value === 'offer' && ['percentage', 'fixed'].includes(discountType.value));
            type.addEventListener('change', refresh);
            type.addEventListener('change', refreshTypeFields);
            type.addEventListener('change', refreshEventDate);
            type.addEventListener('change', refreshMethod);
            type.addEventListener('change', refreshDiscount);
            method.addEventListener('change', refreshMethod);
            discountType.addEventListener('change', refreshDiscount);
            refresh();
            refreshTypeFields();
            refreshEventDate();
            refreshMethod();
            refreshDiscount();
        })();
    </script>
</x-layout.portal>
