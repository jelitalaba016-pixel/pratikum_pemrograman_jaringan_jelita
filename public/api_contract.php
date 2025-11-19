<?php
// File: public/api_contract.php

$contracts = [
  [
    'Endpoint' => '/api/v1/health',
    'Method' => 'GET',
    'ParamsBody' => '-',
    'Response' => '{ "status":"ok", "time":"2025-11-10T09:00:00+08:00" }'
  ],
  [
    'Endpoint' => '/api/v1/version',
    'Method' => 'GET',
    'ParamsBody' => '-',
    'Response' => '{ "version":"1.0.0" }'
  ],
  [
    'Endpoint' => '/api/v1/auth/login',
    'Method' => 'POST',
    'ParamsBody' => '{ "email":"admin@example.com", "password":"123456" }',
    'Response' => '{ "token":"<JWT_TOKEN>" }'
  ],
  [
    'Endpoint' => '/api/v1/users',
    'Method' => 'GET',
    'ParamsBody' => '?page=1&per_page=10',
    'Response' => '{ "data":[{...}], "meta":{...} }'
  ],
  [
    'Endpoint' => '/api/v1/users/{id}',
    'Method' => 'GET',
    'ParamsBody' => '-',
    'Response' => '{ "id":1, "name":"Admin", "email":"admin@gmail.com" }'
  ],
  [
    'Endpoint' => '/api/v1/users',
    'Method' => 'POST',
    'ParamsBody' => '{ "name":"jelita", "email":"jelita@gmail.com", "password":"123456", "role":"user" }',
    'Response' => '{ "success":true, "message":"User berhasil ditambahkan" }'
  ],
  [
    'Endpoint' => '/api/v1/users/{id}',
    'Method' => 'PUT',
    'ParamsBody' => '{ "name":"labats Update", "email":"labats@gmail.com", "role":"admin" }',
    'Response' => '{ "success":true, "message":"User berhasil diupdate" }'
  ],
  [
    'Endpoint' => '/api/v1/users/{id}',
    'Method' => 'DELETE',
    'ParamsBody' => '-',
    'Response' => '{ "deleted":true }'
  ]
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Contract API v1 - PHP Native</title>
  <style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f7f7f7;
        color: #333;
        margin: 20px;
    }
    h2 {
        color: #4a4a4a;
        margin-bottom: 20px;
    }
    h2:hover{
        color: #6c63ff;
        font-size: 25px;
    }
    table {
        border-collapse: collapse;
        width: 100%;
        background-color: #fff;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    th, td {
        padding: 10px;
        text-align: left;
    }
    th {
        background-color: #6c63ff;
        color: #fff;
    }
    tr:nth-child(even) {
        background-color: #f2f2f2;
    }
    pre {
        margin: 0;
        white-space: pre-wrap;
        word-wrap: break-word;
    }
    p {
        margin-top: 20px;
        font-size: 0.9em;
        color: #666;
    }
  </style>
</head>
<body>
  <h2>Contract API v1 – PHP Native</h2>
  <table border="1" cellpadding="6" cellspacing="0">
    <thead>
      <tr>
        <th>Endpoint</th>
        <th>Method</th>
        <th>Params/Body</th>
        <th>Respon</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($contracts as $c): ?>
      <tr>
        <td><?= htmlspecialchars($c['Endpoint']) ?></td>
        <td><?= htmlspecialchars($c['Method']) ?></td>
        <td><pre><?= htmlspecialchars($c['ParamsBody']) ?></pre></td>
        <td><pre><?= htmlspecialchars($c['Response']) ?></pre></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <p>Versi API: v1.0.0 | Dibuat oleh Jelita Di Praktikum Pemrograman Jaringan © <?= date('Y') ?></p>
</body>
</html>
