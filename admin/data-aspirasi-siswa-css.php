<?php header("Content-Type: text/css"); ?>
<style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: #f8f0fc;
            min-height: 100vh;
            padding: 30px;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #b397ff;
            padding: 25px 35px;
            border-radius: 20px;
            margin-bottom: 35px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }

        .header h1 {
            color: white;
            font-size: 2.3em;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }

        .back-btn {
            background: #cdbaff;
            color: white;
            padding: 14px 30px;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-weight: bold;
            font-size: 1.2em;
            text-decoration: none;
            transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .back-btn:hover {
            background: #a584ff;
            transform: scale(1.05);
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        }

        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .filter-section {
            background: #b397ff;
            padding: 30px;
            border-radius: 20px;
            margin-bottom: 35px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .filter-form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            align-items: end;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
        }

        .filter-group label {
            font-weight: bold;
            color: white;
            margin-bottom: 5px;
            font-size: 1.1em;
        }

        .filter-group input,
        .filter-group select {
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1.1em;
            transition: all 0.3s;
        }

        .filter-group input:focus,
        .filter-group select:focus {
            border-color: #b397ff;
            outline: none;
        }

        .search-btn {
            background: #68a5ff;
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
            font-size: 1.2em;
            transition: all 0.3s;
            height: fit-content;
        }

        .search-btn:hover {
            background: #558ee2;
            transform: translateY(-2px);
        }

        .reset-btn {
            background: #6c757d;
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
            font-size: 1.2em;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s;
        }

        .reset-btn:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }

        .table-section {
            background: #b397ff;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
            overflow-x: auto;
        }

        .table-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .table-title h2 {
            color: white;
            font-size: 2em;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #956fff;
            color: white;
            padding: 18px;
            text-align: left;
            font-weight: bold;
            font-size: 1.2em;
        }

        td {
            padding: 15px 18px;
            background: white;
            border-bottom: 2px solid #e0e0e0;
            font-size: 1.1em;
            color: #333;
        }

        tr:hover {
            background: #f5f5f5;
        }

        .status-badge {
            padding: 8px 15px;
            border-radius: 25px;
            font-size: 1em;
            font-weight: bold;
            text-align: center;
            display: inline-block;
        }

        .status-menunggu {
            background: #fff3cd;
            color: #856404;
        }

        .status-diproses {
            background: #cce5ff;
            color: #004085;
        }

        .status-selesai {
            background: #d4edda;
            color: #155724;
        }

        .status-ditolak {
            background: #f8d7da;
            color: #721c24;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1em;
            font-weight: bold;
            text-decoration: none;
            color: white;
            transition: all 0.3s;
            display: inline-block;
        }

        .btn-detail {
            background: #17a2b8;
        }

        .btn:hover {
            transform: scale(1.05);
            opacity: 0.9;
        }

        .no-data {
            text-align: center;
            padding: 60px;
            color: #666;
            font-size: 1.4em;
            background: white;
        }

        @media (max-width: 768px) {
            body {
                padding: 20px;
            }

            .header {
                flex-direction: column;
                gap: 20px;
                text-align: center;
                padding: 20px;
            }

            .header h1 {
                font-size: 2em;
            }

            .filter-form {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .filter-group label {
                font-size: 1em;
            }

            .filter-group input,
            .filter-group select {
                padding: 12px;
                font-size: 1em;
            }

            .search-btn,
            .reset-btn {
                padding: 12px 25px;
                font-size: 1.1em;
            }

            .table-title {
                flex-direction: column;
                gap: 15px;
            }

            .table-title h2 {
                font-size: 1.8em;
            }

            table {
                font-size: 0.95em;
            }

            th {
                padding: 15px;
                font-size: 1.1em;
            }

            td {
                padding: 12px 15px;
                font-size: 1em;
            }

            .status-badge {
                padding: 6px 12px;
                font-size: 0.9em;
            }

            .btn {
                padding: 8px 16px;
                font-size: 0.9em;
            }
        }

        @media (min-width: 1400px) {
            .container {
                max-width: 1600px;
            }

            .header {
                padding: 30px 40px;
            }

            .header h1 {
                font-size: 2.5em;
            }

            .filter-section {
                padding: 35px;
            }

            .table-section {
                padding: 35px;
            }

            th {
                padding: 20px;
                font-size: 1.3em;
            }

            td {
                padding: 18px 20px;
                font-size: 1.2em;
            }

            .btn {
                padding: 12px 22px;
                font-size: 1.1em;
            }
        }
    </style>