<style>
    body {
        font-family: "Poppins", sans-serif;
        background: #f5faff;
        padding: 20px;
        text-align: center;
    }

    .title-albhert {
        font-size: 20px;
        margin-bottom: 12px;
        font-weight: 600;
        color: #1f6fe0;
        letter-spacing: 1px;
        text-transform: uppercase;
        text-shadow: 0 2px 6px rgba(0, 120, 255, 0.25);
    }

    table {
        width: 70%;
        margin: auto;
        border-collapse: collapse;
        background: #ffffff;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0, 120, 255, 0.18);
        font-size: 14px;
        text-align: left;
    }

    th {
        background: linear-gradient(135deg, #2d7df4, #67b3ff);
        color: white;
        padding: 10px;
        font-size: 15px;
        letter-spacing: 0.5px;
    }

    td {
        padding: 8px 12px;
        border-bottom: 1px solid #e3f0ff;
    }

    tr:hover td {
        background: #eef6ff;
        transition: 0.2s;
    }
</style>

<div class="title-albhert">API CONTRACT — by Albhert</div>

<table>
    <tr>
        <th>Endpoint</th>
        <th>Method</th>
        <th>Autentikasi</th>
        <th>Params/Body</th>
        <th>Respon</th>
    </tr>

    <tr><td>/api/v1/health</td><td>GET</td><td>-</td><td>-</td><td>{"status":"ok"}</td></tr>
    <tr><td>/api/v1/version</td><td>GET</td><td>-</td><td>-</td><td>{"version":"1.0.0"}</td></tr>
    <tr><td>/api/v1/contract</td><td>GET</td><td>-</td><td>-</td><td>List of endpoints</td></tr>
    <tr><td>/api/v1/login</td><td>POST</td><td>-</td><td>email, password</td><td>{"token":"..."}</td></tr>
    <tr><td>/api/v1/user</td><td>GET</td><td>Bearer</td><td>-</td><td>User profile</td></tr>
    <tr><td>/api/v1/users</td><td>GET</td><td>Bearer</td><td>page, per_page</td><td>Meta, Data</td></tr>
    <tr><td>/api/v1/users</td><td>POST</td><td>Bearer</td><td>username, email, password</td><td>User created</td></tr>
    <tr><td>/api/v1/users/{id}</td><td>GET</td><td>Bearer</td><td>id</td><td>User detail</td></tr>
    <tr><td>/api/v1/users/{id}</td><td>PUT</td><td>Bearer</td><td>username, email, password</td><td>User updated</td></tr>
    <tr><td>/api/v1/users/{id}</td><td>DELETE</td><td>Bearer</td><td>-</td><td>User deleted</td></tr>
    <tr><td>/api/v1/upload</td><td>POST</td><td>Bearer</td><td>file</td><td>{"url":"uploaded-file"}</td></tr>
</table>
