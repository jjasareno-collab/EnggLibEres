  </div>
</main>

<script>

function updateClock() {
  const now = new Date();
  const opts = { weekday:'short', year:'numeric', month:'short', day:'numeric' };
  const date = now.toLocaleDateString('en-PH', opts);
  const time = now.toLocaleTimeString('en-PH', { hour:'2-digit', minute:'2-digit', second:'2-digit' });
  const el = document.getElementById('liveTime');
  if (el) el.textContent = date + '  •  ' + time;
}
updateClock();
setInterval(updateClock, 1000);
</script>
</body>
</html>
