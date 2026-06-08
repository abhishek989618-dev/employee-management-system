<section>
@if(auth()->user()->role === 'employee')
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            Employee Profile
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            Update your employee profile information.
        </p>
    </header>
    

    <form method="post"
        action="{{ route('profile.update') }}"
        enctype="multipart/form-data"
        class="mt-6">

        @csrf
        @method('patch')

        <!-- Tabs -->
        <div class="flex border-b mb-6">
            <button type="button"
                id="basicTabBtn"
                class="px-4 py-2 border-b-2 border-blue-500">
                Basic Information
            </button>

            <button type="button"
                id="educationTabBtn"
                class="px-4 py-2">
                Education & Documents
            </button>
        </div>

        <!-- TAB 1 -->

        <div id="basicTab">

            <div class="mb-4">
                <x-input-label for="name" value="Full Name" />
                <x-text-input
                    id="name"
                    name="name"
                    type="text"
                    class="mt-1 block w-full"
                    :value="old('name', $user->name)" />
            </div>

            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
                <x-input-error class="mt-2" :messages="$errors->get('email')" />

                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                    <p class="mt-2 font-medium text-sm text-green-600">
                        {{ __('A new verification link has been sent to your email address.') }}
                    </p>
                    @endif
                </div>
                @endif
            </div>

            <div class="mb-4">
                <x-input-label for="phone" value="Phone Number" />
                <x-text-input
                    name="phone"
                    class="mt-1 block w-full"
                    :value="old('phone', $profile->phone ?? '')" />
            </div>

            <div class="mb-4">
                <x-input-label for="dob" value="Date Of Birth" />
                <x-text-input
                    name="dob"
                    type="date"
                    class="mt-1 block w-full"
                    :value="old('dob', $profile->dob ?? '')" />
            </div>

            <div class="mb-4">
                <x-input-label for="gender" value="Gender" />

                <select
                    name="gender"
                    class="w-full border rounded">

                    <option value="">Select Gender</option>

                    <option value="Male"
                        @selected(old('gender', $profile->gender ?? '') == 'Male')>
                        Male
                    </option>

                    <option value="Female"
                        @selected(old('gender', $profile->gender ?? '') == 'Female')>
                        Female
                    </option>
                </select>
            </div>

            <div class="mb-4">
                <x-input-label value="Address Line 1" />
                <x-text-input
                    name="address_line_1"
                    class="mt-1 block w-full"
                    :value="old('address_line_1', $profile->address_line_1 ?? '')" />
            </div>

            <div class="mb-4">
                <x-input-label value="Address Line 2" />
                <x-text-input
                    name="address_line_2"
                    class="mt-1 block w-full"
                    :value="old('address_line_2', $profile->address_line_2 ?? '')" />
            </div>

            <div class="mb-4">
                <x-input-label value="City" />
                <x-text-input
                    name="city"
                    class="mt-1 block w-full"
                    :value="old('city', $profile->city ?? '')" />
            </div>

            <div class="mb-4">
                <x-input-label value="State" />
                <x-text-input
                    name="state"
                    class="mt-1 block w-full"
                    :value="old('state', $profile->state ?? '')" />
            </div>

            <div class="mb-4">
                <x-input-label value="Pincode" />
                <x-text-input
                    name="pincode"
                    class="mt-1 block w-full"
                    :value="old('pincode', $profile->pincode ?? '')" />
            </div>

            <div class="mb-4">
                <x-input-label value="Country" />
                <x-text-input
                    name="country"
                    class="mt-1 block w-full"
                    :value="old('country', $profile->country ?? '')" />
            </div>

            <div class="mb-4">
                <x-input-label value="Profile Photo" />

                <input type="file"
                    name="profile_photo"
                    class="w-full">

                @if(!empty($profile?->profile_photo))
                <img
                    src="{{ asset('storage/'.$profile->profile_photo) }}"
                    width="100"
                    class="mt-2 rounded">
                @endif
            </div>

        </div>

        <!-- TAB 2 -->

        <div id="educationTab" style="display:none;">

            <div id="education-wrapper">

                @forelse($educations as $education)

                <div class="education-row border p-4 mb-3">
                    <input
        type="hidden"
        name="education_id[]"
        value="{{ $education->id }}">


                    <input
                        type="text"
                        name="certificate_name[]"
                        value="{{ $education->certificate_name }}"
                        class="w-full border rounded mb-2">

                    <input
                        type="text"
                        name="institute_name[]"
                        value="{{ $education->institute_name }}"
                        class="w-full border rounded mb-2">

                    <input
                        type="number"
                        name="year_of_completion[]"
                        value="{{ $education->year_of_completion }}"
                        class="w-full border rounded mb-2">
                    

                    <input
                        type="file"
                        name="document_file[]">
                    @if(!empty($education->document_file))

                    @php
                    $extension = strtolower(
                    pathinfo(
                    $education->document_file,
                    PATHINFO_EXTENSION
                    )
                    );
                    @endphp

                    @if(in_array($extension, ['jpg','jpeg','png','gif','webp']))

                    <img
                        src="{{ asset('storage/'.$education->document_file) }}"
                        width="150"
                        class="border rounded mt-2">

                    @elseif($extension === 'pdf')

                    <a
                        href="{{ asset('storage/'.$education->document_file) }}"
                        target="_blank"
                        class="text-blue-600 underline">

                        View Certificate PDF

                    </a>

                    @endif

                    @endif

                    <button type="button"
                        class="remove-education text-red-600">
                        Remove
                    </button>

                </div>

                @empty

                <div class="education-row border p-4 mb-3">
                    <input
        type="hidden"
        name="education_id[]"
        value="{{ $education->id }}">

                    <input
                        type="text"
                        name="certificate_name[]"
                        class="w-full border rounded mb-2"
                        placeholder="Certificate Name">

                    <input
                        type="text"
                        name="institute_name[]"
                        class="w-full border rounded mb-2"
                        placeholder="Institute Name">

                    <input
                        type="number"
                        name="year_of_completion[]"
                        class="w-full border rounded mb-2"
                        placeholder="Year">

                    <input
                        type="file"
                        name="document_file[]"
                        class="w-full mb-2">
                    @@if(!empty($education->document_file))

                    @php
                    $extension = strtolower(
                    pathinfo(
                    $education->document_file,
                    PATHINFO_EXTENSION
                    )
                    );
                    @endphp

                    @if(in_array($extension, ['jpg','jpeg','png','gif','webp']))

                    <img
                        src="{{ asset('storage/'.$education->document_file) }}"
                        width="150"
                        class="border rounded mt-2">

                    @elseif($extension === 'pdf')

                    <a
                        href="{{ asset('storage/'.$education->document_file) }}"
                        target="_blank"
                        class="text-blue-600 underline">

                        View Certificate PDF

                    </a>

                    @endif



                </div>

                @endforelse

            </div>

            <button type="button"
                id="addEducation"
                class="px-4 py-2 bg-red-600 text-white rounded">
                Add Education
            </button>

        </div>

        <div class="mt-6">
            <x-primary-button>
                Save Profile
            </x-primary-button>
        </div>

    </form>
   @endif
</section>

<script>
    document.getElementById('basicTabBtn').onclick = function() {
        document.getElementById('basicTab').style.display = 'block';
        document.getElementById('educationTab').style.display = 'none';
    };

    document.getElementById('educationTabBtn').onclick = function() {
        document.getElementById('basicTab').style.display = 'none';
        document.getElementById('educationTab').style.display = 'block';
    };

    document.getElementById('addEducation').onclick = function() {

        let html = `
        <div class="education-row border p-4 mb-3">

            <input type="hidden"
                   name="education_id[]"
                   value="">

            <input type="text"
                   name="certificate_name[]"
                   placeholder="Certificate Name"
                   class="w-full border rounded mb-2">

            <input type="text"
                   name="institute_name[]"
                   placeholder="Institute Name"
                   class="w-full border rounded mb-2">

            <input type="number"
                   name="year_of_completion[]"
                   placeholder="Year"
                   class="w-full border rounded mb-2">

            <input type="file"
                   name="document_file[]">
                   

            <button type="button"
                class="remove-education text-red-600">
                Remove
            </button>

        </div>
    `;

        document
            .getElementById('education-wrapper')
            .insertAdjacentHTML('beforeend', html);
    };

    document.addEventListener('click', function(e) {

        if (e.target.classList.contains('remove-education')) {
            e.target.closest('.education-row').remove();
        }

    });
</script>