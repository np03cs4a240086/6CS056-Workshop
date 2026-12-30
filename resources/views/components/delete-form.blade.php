@props(['action'])

<form action="{{ $action }}" method="POST" class="inline-form"
      onsubmit="return confirm('Are you sure you want to delete this record?')">

    @csrf
    @method('DELETE')

    <button type="submit"
            class="inline-block rounded-md bg-red-600 px-3 py-2 text-sm font-medium text-white hover:bg-red-700 transition cursor-pointer">
        Delete
    </button>

</form>