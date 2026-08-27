<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Users JSON - CRUD</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f5f5f5;
            margin: 30px;
        }

        h2 {
            text-align: center;
        }

        .form-container {
            background: #fff;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
        }

        .form-group {
            margin-bottom: 10px;
        }

        .form-group label {
            display: inline-block;
            width: 100px;
        }

        .form-group input {
            padding: 7px;
            width: 250px;
        }

        button {
            padding: 6px 12px;
            border: none;
            cursor: pointer;
            border-radius: 3px;
        }

        .btn-add {
            background: #198754;
            color: #fff;
        }

        .btn-edit {
            background: #ffc107;
            color: #000;
        }

        .btn-delete {
            background: #dc3545;
            color: #fff;
        }

        .btn-cancel {
            background: #6c757d;
            color: #fff;
            display: none;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
        }

        th {
            background: #0d6efd;
            color: #fff;
            padding: 10px;
            border: 1px solid #ddd;
        }

        td {
            padding: 8px;
            border: 1px solid #ddd;
        }

        tr:nth-child(even) {
            background: #f9f9f9;
        }

        tr:hover {
            background: #eef5ff;
        }

        .center {
            text-align: center;
        }

        .loading {
            text-align: center;
            font-weight: bold;
            color: #0d6efd;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 5px;
            margin-top: 20px;
        }

        .pagination button {
            background: #fff;
            border: 1px solid #ddd;
            padding: 7px 12px;
        }

        .pagination button:hover {
            background: #e9ecef;
        }

        .pagination button.active {
            background: #0d6efd;
            color: white;
            border-color: #0d6efd;
        }

        .pagination button:disabled {
            background: #e9ecef;
            color: #999;
            cursor: not-allowed;
        }

        .info-pagination {
            text-align: center;
            margin-top: 10px;
            color: #666;
        }
    </style>
</head>

<body>

<h2>Data Users dari JSON API</h2>

<div class="form-container">

    <h3 id="form-title">Tambah User</h3>

    <input type="hidden" id="user-id">

    <div class="form-group">
        <label>Nama:</label>
        <input type="text" id="name">
    </div>

    <div class="form-group">
        <label>Email:</label>
        <input type="email" id="email">
    </div>

    <div class="form-group">
        <label>Nomor HP:</label>
        <input type="text" id="phone">
    </div>

    <div class="form-group">
        <label>Jalan:</label>
        <input type="text" id="street">
    </div>

    <div class="form-group">
        <label>Kota:</label>
        <input type="text" id="city">
    </div>

    <button type="button"
            id="btn-save"
            class="btn-add"
            onclick="saveUser()">
        Simpan
    </button>

    <button type="button"
            id="btn-cancel"
            class="btn-cancel"
            onclick="resetForm()">
        Batal
    </button>

</div>


<table>

    <thead>
        <tr>
            <th width="70">NO / ID</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Nomor HP</th>
            <th>Alamat</th>
            <th width="150">Aksi</th>
        </tr>
    </thead>

    <tbody id="hasil">

        <tr>
            <td colspan="6" class="loading">
                Memuat data...
            </td>
        </tr>

    </tbody>

</table>


<div id="pagination-info" class="info-pagination"></div>

<div id="pagination" class="pagination"></div>


<script>

    const API_URL = "users.php";

    let usersData = [];

    const usersPerPage = 10;

    let currentPage = 1;



    function loadUsers() {

        fetch(API_URL)

        .then(response => {

            if (!response.ok) {
                throw new Error("Gagal mengambil data dari API");
            }

            return response.json();

        })

        .then(data => {

            usersData = data;

            // Jika halaman aktif lebih besar dari jumlah halaman
            const totalPages = Math.ceil(usersData.length / usersPerPage);

            if (currentPage > totalPages && totalPages > 0) {
                currentPage = totalPages;
            }

            if (usersData.length === 0) {

                document.getElementById("hasil").innerHTML = `
                    <tr>
                        <td colspan="6" class="center">
                            Data kosong.
                        </td>
                    </tr>
                `;

                document.getElementById("pagination").innerHTML = "";
                document.getElementById("pagination-info").innerText = "";

                return;
            }

            displayUsers();

        })

        .catch(error => {

            document.getElementById("hasil").innerHTML = `
                <tr>
                    <td colspan="6"
                        style="color:red;text-align:center">
                        Gagal mengambil data JSON.
                    </td>
                </tr>
            `;

            console.error(error);

        });
    }



    function displayUsers() {

        const startIndex =
            (currentPage - 1) * usersPerPage;

        const endIndex =
            startIndex + usersPerPage;

        const pageData =
            usersData.slice(startIndex, endIndex);

        let html = "";


        pageData.forEach((item) => {

            const addressText = item.address
                ? `${item.address.street || ''}, ${item.address.city || ''}`
                : '-';

            const phoneText = item.phone || '-';


            html += `
                <tr>

                    <td class="center">
                        ${item.id}
                    </td>

                    <td>
                        ${item.name || '-'}
                    </td>

                    <td>
                        ${item.email || '-'}
                    </td>

                    <td>
                        ${phoneText}
                    </td>

                    <td>
                        ${addressText}
                    </td>

                    <td class="center">

                        <button
                            class="btn-edit"
                            onclick="editUser(${item.id})">
                            Edit
                        </button>

                        <button
                            class="btn-delete"
                            onclick="deleteUser(${item.id})">
                            Hapus
                        </button>

                    </td>

                </tr>
            `;

        });


        document.getElementById("hasil").innerHTML = html;

        createPagination();

    }


    function createPagination() {

        const totalPages =
            Math.ceil(usersData.length / usersPerPage);

        const pagination =
            document.getElementById("pagination");

        const info =
            document.getElementById("pagination-info");

        let html = "";


        const start =
            (currentPage - 1) * usersPerPage + 1;

        const end =
            Math.min(
                currentPage * usersPerPage,
                usersData.length
            );


        info.innerText =
            `Menampilkan ${start} - ${end} dari ${usersData.length} user`;


        html += `
            <button
                onclick="changePage(${currentPage - 1})"
                ${currentPage === 1 ? "disabled" : ""}>
                Sebelumnya
            </button>
        `;


        for (let i = 1; i <= totalPages; i++) {

            html += `
                <button
                    class="${i === currentPage ? 'active' : ''}"
                    onclick="changePage(${i})">
                    ${i}
                </button>
            `;

        }


        html += `
            <button
                onclick="changePage(${currentPage + 1})"
                ${currentPage === totalPages ? "disabled" : ""}>
                Berikutnya
            </button>
        `;


        pagination.innerHTML = html;

    }



    function changePage(page) {

        const totalPages =
            Math.ceil(usersData.length / usersPerPage);

        if (page < 1 || page > totalPages) {
            return;
        }

        currentPage = page;

        displayUsers();

    }


    function saveUser() {

        const id =
            document.getElementById("user-id").value;

        const name =
            document.getElementById("name").value.trim();

        const email =
            document.getElementById("email").value.trim();

        const phone =
            document.getElementById("phone").value.trim();

        const street =
            document.getElementById("street").value.trim();

        const city =
            document.getElementById("city").value.trim();


        if (!name || !email) {

            alert("Nama dan Email wajib diisi!");

            return;
        }


        const payload = {

            id: id,

            name: name,

            email: email,

            phone: phone,

            street: street,

            city: city

        };


        const method = id ? "PUT" : "POST";


        fetch(API_URL, {

            method: method,

            headers: {
                "Content-Type": "application/json"
            },

            body: JSON.stringify(payload)

        })

        .then(response => {

            if (!response.ok) {
                throw new Error("Gagal menyimpan data");
            }

            return response.json();

        })

        .then(data => {

            alert(data.message);

            resetForm();

            // Setelah tambah/edit, kembali ke halaman pertama
            currentPage = 1;

            loadUsers();

        })

        .catch(error => {

            console.error(error);

            alert("Terjadi kesalahan saat menyimpan data.");

        });

    }


    function editUser(id) {

        const user =
            usersData.find(u => u.id == id);


        if (!user) {

            alert("Data user tidak ditemukan.");

            return;
        }


        document.getElementById("user-id").value =
            user.id;

        document.getElementById("name").value =
            user.name || "";

        document.getElementById("email").value =
            user.email || "";

        document.getElementById("phone").value =
            user.phone || "";


        document.getElementById("street").value =
            user.address
                ? user.address.street || ""
                : "";

        document.getElementById("city").value =
            user.address
                ? user.address.city || ""
                : "";


        document.getElementById("form-title").innerText =
            "Edit User";

        document.getElementById("btn-save").innerText =
            "Update";

        document.getElementById("btn-save").className =
            "btn-edit";

        document.getElementById("btn-cancel").style.display =
            "inline-block";


        // Scroll ke form
        window.scrollTo({
            top: 0,
            behavior: "smooth"
        });

    }



    function deleteUser(id) {

        if (!confirm("Yakin ingin menghapus user ini?")) {
            return;
        }


        fetch(API_URL, {

            method: "DELETE",

            headers: {
                "Content-Type": "application/json"
            },

            body: JSON.stringify({
                id: id
            })

        })

        .then(response => {

            if (!response.ok) {
                throw new Error("Gagal menghapus data");
            }

            return response.json();

        })

        .then(data => {

            alert(data.message);

            loadUsers();

        })

        .catch(error => {

            console.error(error);

            alert("Terjadi kesalahan saat menghapus data.");

        });

    }


    function resetForm() {

        document.getElementById("user-id").value =
            "";

        document.getElementById("name").value =
            "";

        document.getElementById("email").value =
            "";

        document.getElementById("phone").value =
            "";

        document.getElementById("street").value =
            "";

        document.getElementById("city").value =
            "";


        document.getElementById("form-title").innerText =
            "Tambah User";


        document.getElementById("btn-save").innerText =
            "Simpan";

        document.getElementById("btn-save").className =
            "btn-add";


        document.getElementById("btn-cancel").style.display =
            "none";

    }


    loadUsers();

</script>

</body>
</html>