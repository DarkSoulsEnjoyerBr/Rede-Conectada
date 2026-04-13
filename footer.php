&lt;?php
/**
 * includes/footer.php
 * Footer comum de todas as páginas
 * Contém o fechamento do HTML e scripts
 */
?&gt;
    &lt;!-- RODAPÉ --&gt;
    &lt;footer class="bg-dark text-white mt-5 py-4"&gt;
        &lt;div class="container-fluid"&gt;
            &lt;div class="row"&gt;
                &lt;div class="col-md-6"&gt;
                    &lt;h5&gt;🌐 Rede Conectada&lt;/h5&gt;
                    &lt;p class="text-muted"&gt;Sistema de Gestão de Eventos e Inscrições&lt;/p&gt;
                &lt;/div&gt;
                &lt;div class="col-md-6 text-md-end"&gt;
                    &lt;p class="text-muted"&gt;&copy; &lt;?= date('Y') ?&gt; Rede Conectada. Todos os direitos reservados.&lt;/p&gt;
                &lt;/div&gt;
            &lt;/div&gt;
        &lt;/div&gt;
    &lt;/footer&gt;

    &lt;!-- Bootstrap JS - necessário para componentes interativos --&gt;
    &lt;script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"&gt;&lt;/script&gt;
    
    &lt;!-- JavaScript customizado --&gt;
    &lt;script src="&lt;?= BASE_URL ?&gt;assets/js/main.js"&gt;&lt;/script&gt;
&lt;/body&gt;
&lt;/html&gt;
