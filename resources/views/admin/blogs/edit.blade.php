<form action="{{ route('admin.blogs.update', $blog) }}"
      method="POST"
      enctype="multipart/form-data"
      class="bg-white p-6 rounded shadow">
    @csrf
    @method('PUT')

    <input name="title" value="{{ $blog->title }}"
           class="border p-2 w-full mb-3">

    <textarea name="short_description"
              class="border p-2 w-full mb-3">{{ $blog->short_description }}</textarea>

    <textarea name="content"
              class="border p-2 w-full mb-3"
              rows="6">{{ $blog->content }}</textarea>

    @if($blog->image)
        <img src="{{ asset('storage/'.$blog->image) }}"
             class="w-48 mb-3 rounded">
    @endif

    <input type="file" name="image" class="border p-2 w-full mb-3">

    <select name="status" class="border p-2 w-full mb-4">
        <option value="1" {{ $blog->status ? 'selected' : '' }}>Hiển thị</option>
        <option value="0" {{ !$blog->status ? 'selected' : '' }}>Ẩn</option>
    </select>

    <button class="bg-blue-600 text-white px-6 py-2 rounded">
        Cập nhật
    </button>
</form>
