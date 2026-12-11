<!--
  By:     Ziad El-Habashy
  Covers: FR-06 (UR-03)
-->

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Logging out | NextStep</title>
  <script>
    try {
      Object.keys(sessionStorage).filter(function (k) { return k.indexOf("nextstep_") === 0; })
        .forEach(function (k) { sessionStorage.removeItem(k); });
    } catch (e) {}
    window.location.replace("index.php");
  </script>
</head>
<body><p>Logging you out. <a href="index.php">Continue</a></p></body>
</html>
