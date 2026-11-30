document.querySelectorAll('input[type="text"]').forEach(input => {
    input.addEventListener('input', function () {
        this.value = this.value.replace(/[^a-zA-ZÀ-ÿ\s]/g, '');
    });
});

document.querySelectorAll("input[type='date']").forEach(input => {
    // Limite de datas
    input.min = '1900-01-01';
    input.max = '2026-12-31';

    // Verificação do valor
    input.addEventListener('input', function () {

        if (!this.value) return;

        const [ano, mes, dia] = this.value.split('-');

        if (ano.length > 4 || mes.length > 2 || dia.length > 2) {
            this.value = '';
        }

    });
});