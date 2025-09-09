<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panggilan Antrian</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/panggilanAntrian.css') }}">
</head>
<body>

  <div class="container text-center mt-4">
    <h2>Panggilan Antrian</h2>
    <div class="date-time">
      <p>15 April 2024<br>10:15</p>
    </div>

    <!-- Box Antrian Utama -->
    <div class="box-antrian">
      <h1>A101</h1>
      <p>Silahkan menuju <b>Loket 2</b></p>
    </div>

    <!-- Daftar Antrian Selanjutnya -->
    <div class="next-antrian">
      <h5>Daftar Antrian Selanjutnya</h5>
      <table class="table table-borderless text-center mb-0">
        <thead>
          <tr>
            <th>No antrian</th>
            <th>|</th>
            <th>Loket</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>B205</td>
            <td>|</td>
            <td>3</td>
          </tr>
          <tr>
            <td>A102</td>
            <td>|</td>
            <td>4</td>
          </tr>
          <tr>
            <td>C110</td>
            <td>|</td>
            <td>1</td>
          </tr>
        </tbody>
      </table>
    </div>

  </div>

</body>
</html>
