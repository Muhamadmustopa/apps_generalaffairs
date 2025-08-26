
     </main>
  </div>
</div>

<footer class="bg-dark text-white text-center py-3 mt-auto">
  <p class="mb-0">General Affair - Mitra Asa Pratama 2025</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  function filterTable(inputId, tableId) {
    const q = document.getElementById(inputId).value.toLowerCase();
    const rows = document.querySelectorAll(`#${tableId} tbody tr`);
    rows.forEach(tr => {
      tr.style.display = tr.innerText.toLowerCase().includes(q) ? '' : 'none';
    });
  }
</script>
</body>
</html>

</body>
</html>
