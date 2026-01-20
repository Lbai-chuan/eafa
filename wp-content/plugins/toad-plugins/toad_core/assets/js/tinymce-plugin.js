(function() {
    jQuery(document).ready(function(){ 
      let tinymce= window.tinymce;
      function content_remove_style(content){
        let remove_style_content='';

        // 正则合并问题暂时不处理去除行内样式的全部属性，宽高等
        var rel = /\s+style="[^"]*"/g;
        var rel2 = /\s+width="[^"]*"/g;
        var rel3 = /\s+width="[^"]*"/g;
       
  
    
        remove_style_content = content.replace(rel, '');
        remove_style_content = remove_style_content.replace(rel2, '');
        remove_style_content = remove_style_content.replace(rel3, '');
  
        return remove_style_content;
      }
      tinymce.PluginManager.add('clear_inline_style', function( editor, url ) {
            editor.addButton( 'clear_inline_style', {
                text: 'Clear style',
                title : 'Clear style',
                tooltip:'清除所有的样式',
                icon: true,
                onclick: function() {
                  var content = tinymce.activeEditor.getContent();
                  tinymce.activeEditor.setContent(content_remove_style(content))//重新设置
                
                 
                }
            });
      });
   }); 
   
})();