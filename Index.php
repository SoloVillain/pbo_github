<!DOCTYPE html>
<html>
<head>
    <title>Form Input</title>
    <style>
        body {
            background-color: #f2f2f2;
            font-family: Arial, sans-serif;
        }

        .container {
            width: 400px;
            margin: 100px auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        textarea {
            height: 100px;
            resize: none;
        }

        button {
            margin-top: 20px;
            width: 100%;
            padding: 10px;
            background-color: #5a8dee;
            color: white;
            border: none;
            border-radius: 20px;
            cursor: pointer;
        }

        .result {
            margin-top: 30px;
        }
    </style>
</head>
<body>

<div class="container">

    <form method="POST">
        <input type="text" name="nama" placeholder="Firstname">
        <input type="text" name="lastname" placeholder="Lastname">
        <input type="text" name="phone" placeholder="Phone Number">
        <textarea name="alamat" placeholder="Address"></textarea>

        <button type="submit">Submit</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nama = $_POST['nama'];
        $lastname = $_POST['lastname'];
        $phone = $_POST['phone'];
        $alamat = $_POST['alamat'];

        echo "<div class='result'>";
        echo "Hi, my name is $nama $lastname <br>";
        echo "Phone Number : $phone <br>";
        echo "Address : $alamat";
        echo "</div>";
    }
    ?>

</div>

</body>
</html>