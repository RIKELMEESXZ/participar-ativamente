// ==========================================================
// problemasregistrados.js
// Controla o modal de detalhes e o filtro de status
// ==========================================================

// Dados das ocorrências desta página (injetados pelo PHP)
const dadosOcorrencias = JSON.parse(
    document.getElementById('dados-ocorrencias')?.textContent || '[]'
);

// Mapas de estilo (equivalentes aos do PHP)
const corBadge = {
    "Pendente": "bg-yellow-100 text-yellow-700 border border-yellow-300",
    "Em andamento": "bg-blue-100 text-blue-700 border border-blue-300",
    "Resolvido": "bg-green-100 text-green-700 border border-green-300",
};

const iconeStatus = {
    "Pendente": "fa-clock",
    "Em andamento": "fa-spinner",
    "Resolvido": "fa-circle-check",
};

const urlFotos = 'img/problemas/';

// ── Filtro de status (botões acima da listagem) ──
function filtrarStatus(status) {
    const input = document.getElementById('input-status');
    if (!input) return;
    input.value = status;
    input.form.submit();
}

// ── Abre o modal de detalhes de uma ocorrência ──
function abrirModal(id) {
    const oc = dadosOcorrencias.find(o => parseInt(o.id_ocorrencia) === parseInt(id));
    if (!oc) {
        console.error('Ocorrência não encontrada:', id);
        return;
    }

    // Foto
    const fotoWrap = document.getElementById('modalFotoWrap');
    const foto = document.getElementById('modalFoto');
    if (oc.foto) {
        foto.src = urlFotos + oc.foto;
        fotoWrap.classList.remove('hidden');
    } else {
        fotoWrap.classList.add('hidden');
        foto.src = '';
    }

    // Badge de status
    const badge = document.getElementById('modalBadge');
    const classesBadge = corBadge[oc.status] || 'bg-gray-100 text-gray-700 border border-gray-300';
    const icone = iconeStatus[oc.status] || 'fa-circle';
    badge.className = 'px-3 py-1 text-xs rounded-full font-semibold inline-flex items-center gap-1.5 ' + classesBadge;
    badge.innerHTML = `<i class="fa-solid ${icone} text-[10px]"></i> ${escapeHtml(oc.status)}`;

    // Protocolo / Título / Tipo
    document.getElementById('modalProtocolo').textContent =
        '#' + String(oc.id_ocorrencia).padStart(6, '0');
    document.getElementById('modalTitulo').textContent = oc.titulo || '';
    document.getElementById('modalTipo').textContent = oc.tipo || '';

    // Cidadão
    const nomeCompleto = `${oc.morador_nome || ''} ${oc.morador_sobrenome || ''}`.trim();
    document.getElementById('modalCidadao').textContent = nomeCompleto;
    document.getElementById('modalIniciais').textContent =
        (oc.morador_nome ? oc.morador_nome.charAt(0).toUpperCase() : '');

    // Descrição
    document.getElementById('modalDescricao').textContent = oc.descricao || '';

    // Localização
    document.getElementById('modalCidade').textContent = oc.cidade || '';
    document.getElementById('modalBairro').textContent = oc.bairro || '';
    document.getElementById('modalRua').textContent = oc.rua || '';

    const refWrap = document.getElementById('modalRefWrap');
    const refSpan = document.getElementById('modalReferencia');
    if (oc.referencia) {
        refSpan.textContent = oc.referencia;
        refWrap.classList.remove('hidden');
    } else {
        refWrap.classList.add('hidden');
    }

    // Data
    document.getElementById('modalData').textContent = formatarData(oc.data_registro);

    // Exibe o modal
    const modal = document.getElementById('modalDetalhes');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden';
}

// ── Fecha o modal ──
function fecharModal() {
    const modal = document.getElementById('modalDetalhes');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.style.overflow = '';
}

// Fecha ao clicar fora do conteúdo
document.getElementById('modalDetalhes')?.addEventListener('click', function (e) {
    if (e.target === this) fecharModal();
});

// Fecha com a tecla ESC
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') fecharModal();
});

// ── Utilitários ──
function formatarData(dataStr) {
    if (!dataStr) return '';
    const d = new Date(dataStr.replace(' ', 'T'));
    if (isNaN(d)) return dataStr;
    const dia = String(d.getDate()).padStart(2, '0');
    const mes = String(d.getMonth() + 1).padStart(2, '0');
    const ano = d.getFullYear();
    return `${dia}/${mes}/${ano}`;
}

function escapeHtml(str) {
    const div = document.createElement('div');
    div.textContent = str ?? '';
    return div.innerHTML;
}                    