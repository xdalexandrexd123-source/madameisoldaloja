<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-col">
            <h3>Madame Isolda</h3>
            <p>Elegância e sofisticação em cada peça. Moda feminina para mulheres que valorizam estilo e presença.</p>
        </div>

        <div class="footer-col">
            <h4>Contato</h4>
            <p>WhatsApp: <a href="https://wa.me/<?php echo htmlspecialchars($whatsapp_number); ?>" target="_blank"><?php echo htmlspecialchars($whatsapp_number); ?></a></p>
            <p>Instagram: <a href="<?php echo htmlspecialchars($instagram_url); ?>" target="_blank">@boutiquemadameisolda</a></p>
            <p>E-mail: <a href="mailto:<?php echo htmlspecialchars($site_email); ?>"><?php echo htmlspecialchars($site_email); ?></a></p>
        </div>

        <div class="footer-col">
            <h4>Localização</h4>
            <p><?php echo htmlspecialchars($site_location); ?></p>
        </div>
    </div>
</footer>

</body>
</html>