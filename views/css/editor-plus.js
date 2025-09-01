(function() {
  function enhance(EditorInstance) {
    // 1) añadir plugins
    if (!EditorInstance.settings.plugins.includes('fontselect')) {
      EditorInstance.settings.plugins += ' fontselect fontsizeselect';
    }
    // 2) añadir botones en la toolbar
    if (!EditorInstance.settings.toolbar.includes('fontselect')) {
      EditorInstance.settings.toolbar = EditorInstance.settings.toolbar.replace(
        'bold italic underline',
        'fontselect fontsizeselect bold italic underline'
      );
    }
    // 3) permitir etiquetas <style>
    EditorInstance.settings.extended_valid_elements =
      (EditorInstance.settings.extended_valid_elements || '') + ',style[type|media]';
  }

  document.addEventListener('DOMContentLoaded', function() {
    if (typeof tinymce === 'undefined') {
      return;
    }

    // Para nuevos editores
    tinymce.on('AddEditor', function(e) {
      enhance(e.editor);
    });

    // Para editores ya inicializados
    tinymce.editors.forEach(enhance);
  });
})();
