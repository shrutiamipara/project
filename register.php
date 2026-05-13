<?php
session_start();
require_once('config/connect.php');
include 'inc/nav.php';
?>
<html>

<head>
    <style>
        body {
            /* background: linear-gradient(135deg, #4d8fc3, #7d388f); */
            color: black;
            background: linear-gradient(135deg, #ffcc99, #aaffa9);

        }

        .main {
            max-width: 300px;
            margin: 20px auto;
            padding: 20px;
            background-color: white;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        label {
            display: block;
            margin-bottom: 8px;
        }

        input,
        textarea {
            width: 100%;
            padding: 8px;
            margin-bottom: 16px;
            box-sizing: border-box;
        }

        button {
            background-color: #333;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
        }
    </style>
</head>

<body>
    <center>

        <h1>Register An Account</h1>

        <div class="main">
            <form class="logregform" method="post" action="registerprocess.php">
                <table>
                    <tr>
                        <th>
                            <label>Name</label>
                        </th>
                        <td>
                            <input type="text" name="name" value="">
                        </td>
                    </tr>
                    <tr>
                        <th>
                            <label>Surname</label>
                        </th>
                        <td>
                            <input type="text" name="surname" value="">
                        </td>
                    </tr>
                    <tr>
                        <th>
                            <label>E-mail Address</label>
                        </th>
                        <td>
                            <input type="text" name="email" value="">
                        </td>
                    </tr>

                    <tr>
                        <th>
                            <label>Password</label>
                        </th>
                        <td>
                            <input type="password" name="password" value="">
                        </td>
                    </tr>
                    <tr>
                        <th>

                            <label>Re-enter Password</label>
                        </th>
                        <td>

                            <input type="password" name="passwordagain" value="">
                        </td>
                    </tr>
                    <tr>
                        <th>
                            <button type="submit" class="button btn-md pull-right">Register</button>
                        </th>
            </form>
        </div>
    </center>
</body>
</html>
<?php //include 'inc/footer.php'; ?>