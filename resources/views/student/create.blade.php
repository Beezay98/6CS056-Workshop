<x-layouts.app title="Create Student">
    <div class="mx-auto w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-4 shadow-sm md:p-6">
        <h1 class="mb-6 text-2xl font-semibold text-gray-900">Create Student</h1>

        @if($errors->any())
            <div class="mb-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <h3 class="mb-1 font-medium">Please fix the following errors:</h3>
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/students" method="POST">
            @csrf
            <x-form-input name="name" label="Name" />
            <x-form-input name="email" label="Email" type="email" />
            <x-form-input name="phone" label="Phone" />
            <x-form-textarea name="address" label="Address" />
            <x-form-input name="date_of_birth" label="Date of Birth" type="date" />

            <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                <button type="submit"
                        class="w-full cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-center text-sm font-medium text-white hover:bg-blue-700 sm:w-auto">
                    Create Student
                </button>
                <a href="/students"
                   class="w-full rounded-md border border-gray-300 bg-white px-4 py-2 text-center text-sm font-medium text-gray-700 hover:bg-gray-50 sm:w-auto">
                    Back to Students
                </a>
            </div>
        </form>
    </div>
</x-layouts.app>