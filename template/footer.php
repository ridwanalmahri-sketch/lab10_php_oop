</main>
</div>
<footer><p>Praktikum Pemrograman Web</p></footer>
<script>
document.querySelectorAll('.layout > nav a').forEach((a) => {
  if (a.pathname === location.pathname) a.classList.add('aktif');
});
</script>
</body>
</html>
