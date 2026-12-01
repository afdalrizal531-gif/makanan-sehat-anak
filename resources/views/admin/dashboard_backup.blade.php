<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Piring Ceria</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f7f6;
            color: #25332b;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 245px;
            background: #153e2b;
            color: white;
            padding: 28px 18px;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }

        .brand {
            padding: 0 12px 30px;
            border-bottom: 1px solid rgba(255,255,255,.15);
        }

        .brand h2 {
            font-size: 23px;
            margin-bottom: 7px;
        }

        .brand p {
            color: #b8d4c2;
            font-size: 12px;
        }

        .menu-title {
            color: #9fbea9;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1px;
            margin: 28px 12px 12px;
        }

        .menu a {
            display: block;
            text-decoration: none;
            color: #dcebe1;
            padding: 13px 14px;
            border-radius: 8px;
            margin-bottom: 7px;
            font-size: 14px;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: #2e704b;
            color: white;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 25px;
        }

        .sidebar-bottom form button {
            width: 100%;
            padding: 12px;
            border: 1px solid #759b82;
            border-radius: 8px;
            background: transparent;
            color: white;
            cursor: pointer;
            font-size: 14px;
        }

        .sidebar-bottom form button:hover {
            background: #a52f35;
            border-color: #a52f35;