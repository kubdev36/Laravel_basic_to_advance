<h1> Tin Tức </h1>

<form action="/tin-tuc" method="POST">
  @csrf
  <input type="text" name="name" placeholder="Nhập tên">
  <button type="submit">Cập nhật</button>
</form>