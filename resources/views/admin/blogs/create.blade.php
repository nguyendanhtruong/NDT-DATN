<form action="{{ route('admin.blogs.store') }}"
      method="POST"
      enctype="multipart/form-data"
      class="bg-white p-6 rounded shadow">
    @csrf

    <input name="title" class="border p-2 w-full mb-3" placeholder="Tiêu đề">

    <textarea name="short_description"
              class="border p-2 w-full mb-3"
              placeholder="Mô tả ngắn"></textarea>

    <textarea name="content"
              class="border p-2 w-full mb-3"
              rows="6"
              placeholder="Nội dung"></textarea>

    <input type="file" name="image" class="border p-2 w-full mb-3">

    <select name="status" class="border p-2 w-full mb-4">
        <option value="1">Hiển thị</option>
        <option value="0">Ẩn</option>
    </select>

    <button class="bg-pink-600 text-white px-6 py-2 rounded">
        Lưu
    </button>
</form>
