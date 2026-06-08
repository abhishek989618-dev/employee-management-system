<x-app-layout>

<div class="max-w-5xl mx-auto py-6">

<h3 class="text-xl font-bold mt-6 mb-4">
    Education & Documents
</h3>

@forelse($employee->educations as $education)

<div class="border rounded-lg p-4 mb-4 bg-white shadow">

    <div class="grid md:grid-cols-2 gap-4">

        <div>

            <p>
                <strong>Certificate:</strong>
                {{ $education->certificate_name }}
            </p>

            <p>
                <strong>Institute:</strong>
                {{ $education->institute_name }}
            </p>

            <p>
                <strong>Year:</strong>
                {{ $education->year_of_completion }}
            </p>

        </div>

        <div>

            @if($education->document_file)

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
                        alt="Certificate Document"
                        class="max-w-xs border rounded shadow">

                    <div class="mt-2">
                        <a
                            href="{{ asset('storage/'.$education->document_file) }}"
                            target="_blank"
                            class="text-blue-600 underline">
                            View Full Image
                        </a>
                    </div>

                @elseif($extension === 'pdf')

                    <div class="border p-3 rounded bg-gray-50">

                        <p class="font-semibold">
                            PDF Document
                        </p>

                        <a
                            href="{{ asset('storage/'.$education->document_file) }}"
                            target="_blank"
                            class="text-blue-600 underline">
                            Open PDF
                        </a>

                    </div>

                @elseif(in_array($extension, ['doc','docx']))

                    <div class="border p-3 rounded bg-gray-50">

                        <p class="font-semibold">
                            Word Document
                        </p>

                        <a
                            href="{{ asset('storage/'.$education->document_file) }}"
                            target="_blank"
                            class="text-blue-600 underline">
                            Download Document
                        </a>

                    </div>

                @else

                    <a
                        href="{{ asset('storage/'.$education->document_file) }}"
                        target="_blank"
                        class="text-blue-600 underline">
                        Download File
                    </a>

                @endif

            @else

                <span class="text-gray-500">
                    No document uploaded
                </span>

            @endif

        </div>

    </div>

</div>

@empty

<div class="alert alert-warning">
    No education records found.
</div>

@endforelse
</div>

</x-app-layout>