<?php

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type");


$file = 'users.json';

$method = $_SERVER['REQUEST_METHOD'];



function getData($file)
{
    if (!file_exists($file)) {

        file_put_contents(
            $file,
            json_encode([], JSON_PRETTY_PRINT)
        );

    }


    $content = file_get_contents($file);

    $data = json_decode($content, true);


    return is_array($data) ? $data : [];
}



function saveData($file, $data)
{
    $json = json_encode(
        $data,
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
    );


    if (file_put_contents($file, $json) === false) {

        http_response_code(500);

        echo json_encode([
            "message" =>
            "Gagal menulis ke file users.json. Cek izin akses folder!"
        ]);

        exit;
    }
}


$users = getData($file);



switch ($method) {



    case 'GET':

        echo json_encode(
            $users,
            JSON_UNESCAPED_UNICODE
        );

        break;



    case 'POST':

        $input =
            json_decode(
                file_get_contents('php://input'),
                true
            );


        if (
            !$input ||
            empty($input['name']) ||
            empty($input['email'])
        ) {

            http_response_code(400);

            echo json_encode([
                "message" =>
                "Data nama dan email wajib diisi!"
            ]);

            exit;
        }


        $newId =
            count($users) > 0
            ? max(array_column($users, 'id')) + 1
            : 1;


        $newUser = [

            "id" => $newId,

            "name" => $input['name'],

            "username" => "",

            "email" => $input['email'],

            "address" => [

                "street" =>
                    $input['street'] ?? '',

                "suite" => "",

                "city" =>
                    $input['city'] ?? '',

                "zipcode" => "",

                "geo" => [

                    "lat" => "",

                    "lng" => ""

                ]

            ],

            "phone" =>
                $input['phone'] ?? '',

            "website" => "",

            "company" => [

                "name" => "",

                "catchPhrase" => "",

                "bs" => ""

            ]

        ];


        // Tambahkan ke array
        $users[] = $newUser;


        // Simpan
        saveData($file, $users);


        echo json_encode([

            "message" =>
                "User berhasil ditambahkan",

            "data" =>
                $newUser

        ]);

        break;




    case 'PUT':

        $input =
            json_decode(
                file_get_contents('php://input'),
                true
            );


        $id =
            $input['id'] ?? null;


        if (!$id) {

            http_response_code(400);

            echo json_encode([
                "message" =>
                "ID user wajib diisi!"
            ]);

            exit;
        }


        $found = false;


        foreach ($users as &$user) {

            if ($user['id'] == $id) {

                // Nama
                if (isset($input['name'])) {
                    $user['name'] =
                        $input['name'];
                }


                // Email
                if (isset($input['email'])) {
                    $user['email'] =
                        $input['email'];
                }


                // Nomor HP
                if (isset($input['phone'])) {
                    $user['phone'] =
                        $input['phone'];
                }


                // Pastikan address tersedia
                if (!isset($user['address'])) {

                    $user['address'] = [];

                }


                // Jalan
                if (isset($input['street'])) {

                    $user['address']['street'] =
                        $input['street'];

                }


                // Kota
                if (isset($input['city'])) {

                    $user['address']['city'] =
                        $input['city'];

                }


                $found = true;

                break;
            }
        }


        unset($user);


        if (!$found) {

            http_response_code(404);

            echo json_encode([
                "message" =>
                "User tidak ditemukan"
            ]);

            exit;
        }


        // Simpan perubahan
        saveData($file, $users);


        echo json_encode([
            "message" =>
            "User berhasil diperbarui"
        ]);

        break;




    case 'DELETE':

        $input =
            json_decode(
                file_get_contents('php://input'),
                true
            );


        $id =
            $input['id'] ?? null;


        if (!$id) {

            http_response_code(400);

            echo json_encode([
                "message" =>
                "ID user wajib diisi!"
            ]);

            exit;
        }


        $found = false;


        $users =
            array_values(
                array_filter(
                    $users,
                    function ($user) use ($id, &$found) {

                        if ($user['id'] == $id) {

                            $found = true;

                            return false;

                        }

                        return true;
                    }
                )
            );


        if (!$found) {

            http_response_code(404);

            echo json_encode([
                "message" =>
                "User tidak ditemukan"
            ]);

            exit;
        }


        // Simpan
        saveData($file, $users);


        echo json_encode([
            "message" =>
            "User berhasil dihapus"
        ]);

        break;



    default:

        http_response_code(405);

        echo json_encode([
            "message" =>
            "Method tidak diperbolehkan"
        ]);

        break;
}

?>