<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Create First User</title>
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            background: #316a88;
            font-family: 'Roboto', sans-serif;
        }
        .header {
            font-size: 22px;
            text-align: center;
            background: #327298;
            padding: 15px 20px;
            color: #ffffff;
            letter-spacing: 1px;
        }
        .form-wrapper {
            max-width: 450px;
            background: #ffffff;
            margin: 20px auto;
            box-shadow: 0 0 1px;
        }
        .form {
            padding: 20px;
        }
        .form-element {
            margin-bottom: 10px;
        }
        .form-element label {
            font-size: 15px;
            margin-bottom: 3px;
            display: block;
            color: #4e4e4e;
        }
        .form-input {
            width: 100%;
            padding: 5px 8px;
            font-size: 17px;
            border: 1px solid rgb(192, 192, 192);
            outline: 0;
        }
        .text-center {
            text-align: center;
        }
        .text-danger {
            color: rgb(223, 4, 4);
        }
        input[type='submit'],
        input[type='reset'] {
            background: #22668a;
            padding: 7px 25px;
            font-size: 17px;
            color: #ffffff;
            border: 1px solid #096ca1;
            outline: 0;
            cursor: pointer;
            font-family: 'Roboto', sans-serif;
            margin-top: 5px;
            letter-spacing: 1px;
        }
        input[type='reset'] {
            background: #4e4e4e;
        }
        input[type='submit']:active,
        input[type='reset']:active {
            box-shadow: inset 0 1px 2px;
        }
        .dev {
            margin-top: 15px;
        }
        .dev span {
            color: #096ca1;
        }
    </style>
</head>
<body>
    <div class="form-wrapper">
        <div class="header">Create User</div>
        <form action="" method="post" class="form">
            <div class="form-element">
                <label for="">Name <span class="text-danger">*</span></label>
                <input type="text" required class="form-input">
            </div>
            <div class="form-element">
                <label for="">Username <span class="text-danger">*</span></label>
                <input type="text" required class="form-input">
            </div>
            <div class="form-element">
                <label for="">E-Mail</label>
                <input type="email" class="form-input">
            </div>
            <div class="form-element">
                <label for="">Password <span class="text-danger">*</span></label>
                <input type="password" required class="form-input">
            </div>
            <div class="form-element">
                <label for="">Confirm Password <span class="text-danger">*</span></label>
                <input type="password" required class="form-input">
            </div>
            <div class="text-center">
                <input type="reset" value="Reset">
                <input type="submit" value="Save User">
            </div>
            <div class="text-center dev">
                Developed By ❤️ <span>DevClub</span>
            </div>
        </form>
    </div>
</body>
</html>
