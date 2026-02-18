<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<!-- tips dalam mmenggunakan tag php  -->
<!-- 1. jika 1 file itu full php maka gunakan saja untuk pembukaan dan gakp erlu tag penutup , namun kalau dicampur dengan html  barulah perlu penutup  -->




    <?php
        echo "Hello, World! <br>";
        echo "hi";
        // biar echo selanjutnya ada dibawah maka br nya harus di dalam tanda kutip biar muncul di browser
    

        // ternary operator atau if else tapi lebih ringkas 
        // rumusnya
        // (kondisi ? nilai_jika_benar : nilai_jika_salah);

        // ini contohnya

        echo "namaku "  . ($nama == "adek ilham " ? "yang ngetik ini bukan habib" : "habib") . "<br>"; 



        // Contoh penggunaan operator logika
        $x = true;
        $y = false;
        echo "AND: " . ($x && $y ? "true" : "false") . "<br>";   // munculkan / ech " and : ...."  yang mana  .... itu adalah hasil dari jika isi var x dan y itu true maka tulis " true" jika tidak maka tulis " false"
        echo "OR: " . ($x || $y ? "true" : "false") . "<br>";
        echo "NOT: " . (!$x ? "true" : "false") . "<br>"; // NOT itu kebalikan dari nilai aslinya


        // Variabel dalam PHP
        $nama = "John Doe"; // string
        $umur = 25; // integer
        $tinggi = 175.5; // float
        $is_student = true; // boolean
        $null_value = null; // null
        $hobi = array("Membaca", "Bersepeda", "Bermain Musik");    // array

        echo $hobi[2];

        // menampilkan variabel
        echo "Nama: " . $nama . "<br>";
        echo "Umur: " . $umur . " tahun<br>";
        echo "Tinggi: " . $tinggi . " cm<br>";
        echo "Is Student: " . ($is_student ? "Yes" : "No") . "<br>";
        echo "Null Value: " . ($null_value === null ? "NULL" : $null_value) . "<br>";  // pengecekan null jika null maka tampilkan jata NULL
        echo "Hobi: ";
        foreach ($hobi as $hobi_item) {
            echo $hobi_item . ", ";
        };



        ///////////////////////== /\  ARRAY  /\ ==/////////////////////////////
        // array biasa 
        $buah = array("apel", "jeruk", "mangga");
        echo $buah[2] . "<br>"; // mangga   

        // array asosiatif
        $user = array (
            "nama" => "dodo",
            "usia" => 20,
            "alamat" => "tanggerang"
        );

        echo "Nama user" . $user["nama"] . "dan usianya" . $user["usia"] . "juga alamatnya" . $user["alamat"];

        // contoh array  asosiatif  kompleks 

        $mahasiswa = array(
            array(
                "nama" => "Andi",
                "nilai" => array(
                    "matematika" => 90,
                    "fisika" => 85
                )
            ),
            array(
                "nama" => "Budi",
                "nilai" => array(
                    "matematika" => 80,
                    "fisika" => 88
                )
            )
        );


    // menampilkan nilai fisika andi
    echo "<br> Nilai fisika Andi: " . $mahasiswa[0]["nilai"]["fisika"] . "<br>";

    // contoh array asosiatif kompleks di dunia kerja 
    $order = [
        "order_id" => "ORD-20260129-0001",    // kalau kayak order id gini itu namanya 1 nilai 
        "created_at" => "2026-01-29 09:12:33",
        "status" => "pending",
        // customer details ini disebut entity 
        "customer" => [
            "customer_id" => 1024,
            "name" => "Andi Setiawan",
            "email" => "andi@contoh.com",
            "phone" => "+628123456789",

            "addresses" => [
                "billing" => [
                    "street" => "Jl. Mawar 12",
                    "city" => "Surabaya",
                    "postal" => "60111",
                ],

                "shipping" => [
                    "street" => "Jl. Melati 4",
                    "city" => "Surabaya",
                    "postal" => "60112",
                ],
            ],

            "loyalty" => [
                "tier" => "gold",
                "points" => 1350,
            ],

        ],

        "items" => [  //dalam 1 order ada ebih dari 1 item 
            [
                "sku" => "TSH-XL-RED",
                "product_id" => 501,
                "name" => "T-Shirt Premium (XL, Red)",
                "qty" => 2,
                "price" => 120000, // in IDR
                "discount" => 0,
                "tax" => 12000,
                "meta" => [
                    "size" => "XL",
                    "color" => "Red",
                    "vendor" => "VendorA",
                ]
            ],
            [
                "sku" => "MUG-LOGO",
                "product_id" => 701,
                "name" => "Mug Logo",
                "qty" => 1,
                "price" => 45000,
                "discount" => 5000,
                "tax" => 4500,
                "meta" => [
                    "material" => "ceramic",
                ]
            ],
        ],

        "shipping" => [
            "method" => "JNE Regular",
            "cost" => 20000,
            "tracking" => null,
            "address" => "shipping", 
        ],

        "payment" => [
            "method" => "bank_transfer",
            "provider" => "BCA",
            "amount" => 317500,
            "paid_at" => null,
            "status" => "unpaid"
        ],

        "totals" => [
            "sub_total" => 285000,
            "discount_total" => 5000,
            "tax_total" => 16500,
            "shipping_total" => 20000,
            "grand_total" => 317500
        ],

        "tags" => ["promo-januari", "first-time-buyer"],
        "notes" => null,
        "history" => [
            ["when" => "2026-01-29 09:12", "by" => "system", "action" => "order_created"],
        ],

        "meta" => [
            "source" => "web",
            "utm" => ["campaign" => "januari-sale", "medium" => "email"]
        ],
    ];




        // object
        class Mobil {
            public $merk;
            public $warna;

            function __construct($merk, $warna) {
                $this->merk = $merk;
                $this->warna = $warna;
            }

            function getInfo() {
                return "Mobil merk " . $this->merk . " berwarna " . $this->warna;
            }
        }
        $mobil_saya = new Mobil("Toyota", "Merah");

        echo "<br>";
        echo $mobil_saya->getInfo() . "<br>";



        // Struktur kendali dalam PHP
        // if-else
        if ($umur < 18) {
            echo "Kamu masih di bawah umur.<br>";
        } else {
            echo "Kamu sudah dewasa.<br>";
        }
        // switch-case
        $hari = 3;
        switch ($hari) {
            case 1:
                echo "Senin<br>";
                break;
            case 2:
                echo "Selasa<br>";
                break;
            case 3:
                echo "Rabu<br>";
                break;
            default:
                echo "Hari tidak valid<br>";
        }


    ?>
    
</body>
</html>