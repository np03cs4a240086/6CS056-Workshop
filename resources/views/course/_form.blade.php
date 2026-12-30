<x-form-input
    name="name"
    label="Course Name"
    :value="$course->name"
/>

<x-form-textarea
    name="description"
    label="Description"
    :value="$course->description"
    rows="4"
/>

<x-form-input
    name="duration"
    label="Duration (weeks)"
    type="number"
    :value="$course->duration"
    min="1"
/>

<x-form-input
    name="fee"
    label="Fee"
    type="number"
    :value="$course->fee"
    min="0"
    step="0.01"
/>

<x-form-select
    name="difficulty"
    label="Difficulty"
    :options="['Easy', 'Medium', 'Hard']"
    :value="$course->difficulty"
/>

<div class="mb-4">

    <label class="flex items-center gap-2 text-sm font-medium text-gray-700">

        <input
            type="checkbox"
            name="is_active"
            value="1"
            @checked(old('is_active', $course->is_active ?? true))
            class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
        >

        Active

    </label>

    @error('is_active')
        <p class="mt-1 text-sm text-red-600">
            {{ $message }}
        </p>
    @enderror

</div>