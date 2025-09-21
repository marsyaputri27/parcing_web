const express = require("express");
const app = express();
const port = 4000;

// endpoint root
app.get("/", (req, res) => {
  res.send("Bridge jalan 🚀");
});

// endpoint open-gate (dummy dulu, belum kirim ke Arduino)
app.get("/open-gate", (req, res) => {
  console.log(" Endpoint /open-gate dipanggil");
  res.json({ success: true, message: "Perintah OPEN diterima (dummy)" });
});

app.listen(port, () => {
  console.log(`Bridge running at http://localhost:${port}`);
});
