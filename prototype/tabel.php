<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Table CRUD</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>
    <h2>Data Table</h2>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody id="data-table">
            <!-- Data akan dimuat melalui AJAX -->
        </tbody>
    </table>

    <h3>Tambah Data</h3>
    <form id="add-form">
        <input type="text" id="nama" name="nama" placeholder="Masukkan Nama" required>
        <button type="submit">Tambah</button>
    </form>

    <script>
    function loadData() {
        $.get("load_data.php", function(data) {
            $("#data-table").html(data);
        });
    }

    $(document).ready(function() {
        loadData();

        $("#add-form").submit(function(e) {
            e.preventDefault();
            $.post("add_data.php", {
                nama: $("#nama").val()
            }, function() {
                loadData();
                $("#nama").val("");
            });
        });

        $(document).on("click", ".delete-btn", function() {
            let id = $(this).data("id");
            $.post("delete_data.php", {
                id: id
            }, function() {
                loadData();
            });
        });
    });
    </script>
</body>

</html>