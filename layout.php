<!DOCTYPE html>
<html>
<head>
    <title><?= $pageTitle ?? 'TechSkills Institute' ?></title>
    <style>
        html, body {
            margin: 0;
            padding: 0;
            height: 100%;
            width: 100%;
            background-color: #fff;
            color: #000;
            font-family: 'Segoe UI', Roboto, Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* === Main container for form or content === */
        .container {
            width: 100%;
            max-width: 600px;
            background: #f9f9f9;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            padding: 40px 50px;
            box-sizing: border-box;
            text-align: center;
        }

        h1 {
            font-size: 28px;
            margin-bottom: 30px;
            text-align: center;
            font-weight: 700;
        }

        /* === Form styling === */
        form {
            display: flex;
            flex-direction: column;
            gap: 18px;
            width: 100%;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            width: 100%;
        }

        label {
            font-weight: 600;
            margin-bottom: 5px;
            font-size: 15px;
        }

        input[type="text"],
        input[type="email"],
        select {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
            background-color: #fff;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        select:focus {
            border-color: #000;
            box-shadow: 0 0 0 3px rgba(0, 0, 0, 0.1);
            outline: none;
        }

        .button {
            margin-top: 10px;
            padding: 12px 20px;
            background-color: #000;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            font-size: 15px;
            width: 100%;
            transition: background-color 0.3s, transform 0.2s;
        }

        .button:hover {
            background-color: #333;
            transform: translateY(-1px);
        }

        /* === Success / Error Messages === */
        .error {
            color: #d00;
            margin-top: 10px;
            font-weight: 600;
        }

        .success {
            color: #080;
            margin-top: 10px;
            font-weight: 600;
        }

        /* === Table Styling (for manage pages) === */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }

        th, td {
            border: 1px solid #000;
            padding: 12px;
            text-align: center;
        }

        th {
            background-color: #f5f5f5;
        }

        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 10px;
        }

        .edit-btn, .delete-btn {
            border: none;
            padding: 8px 14px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .edit-btn {
            background-color: #444;
            color: #fff;
        }

        .edit-btn:hover {
            background-color: #000;
        }

        .delete-btn {
            background-color: #e31111;
            color: #fff;
        }

        .delete-btn:hover {
            background-color: #b30000;
        }

    </style>
</head>
<body>
    <div class="container">
