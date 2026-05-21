<html>
    <head>

    </head>
    <body>
        <div>
            <h1>Cadastrar</h1>
        </div>
    <form action="salvar.php" method="POST">

        <div>
            <h2>Identificação</h2>
            <div>
                <div>
                    <label for="nome">Nome do Minério</label>
                    <input type="text" name="nome" placeholder="Ex: Quartzo Rosa" required>
                </div>

                <div>
                    <label for="tipo">Tipo</label>
                    <input type="text" name="tipo" placeholder="Ex: Silicato, Óxido, Sulfeto…" class="input">
                    <datalist id="tipos-list">
                        <option value="Silicato">
                        <option value="Óxido">
                        <option value="Sulfeto">
                        <option value="Carbonato">
                        <option value="Fosfato">
                        <option value="Haleto">
                        <option value="Elemento Nativo">
                        <option value="Gema">
                    </datalist>
                </div>

                <div>
                    <label for="cor">Cor</label>
                    <input type="text" id="cor" name="cor" placeholder="Ex: Transparente, Rosa, Verde…">
                </div>

                <div>
                    <label for="dureza">Dureza (Escala de Mohs)</label>
                    <input type="text" name="dureza" placeholder="Ex: 6 ou 7">
                </div>

                <div>
                    <label for="local_encontrado">Local Encontrado</label>
                    <input type="text" name="local_encontrado" placeholder="Ex: Xique-Xique, BA">
                </div>
            </div>
        </div>
        <div>
            <h2>Descrição</h2>
            <div>
                <label>Descrição Detalhada</label>
                <textarea id="descricao" name="descricao" rows="5" placeholder="Descreva características, origem, composição química, aplicações…" class="input textarea"></textarea>
            </div>
        </div>

        <div>
            <h2>Fotografia</h2>
            <div>
                <input type="file" name="foto" accept="image/jpeg,image/png" required>
                <div>
                    <img id="previewImg" src="" alt="Preview">
                    <button type="button" class="remove-preview" onclick="removerPreview()">Remover</button>
                </div>
            </div>
            <span class="field-error"></span>
        </div>

        <div>
            <a href="index.php">Cancelar</a>
            <button type="submit" name="cadastrar">Salvar Minério</button>
        </div>
    </form>
    </body>
</html>