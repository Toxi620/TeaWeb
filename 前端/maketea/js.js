// 使用JavaScript来处理非悬停元素的缩小  
document.querySelectorAll('.item-group .item').forEach(function(item) {  
    item.addEventListener('mouseenter', function() {  
      // 放大当前元素  
      this.style.transform = 'scale(1.2)';  
      this.style.zIndex = 2;  
        
      // 缩小其他元素  
      document.querySelectorAll('.item-group .item:not(:hover)').forEach(function(otherItem) {  
        otherItem.style.transform = 'scale(0.95)';  
      });  
    });  
      
    item.addEventListener('mouseleave', function() {  
      // 还原所有元素的大小  
      document.querySelectorAll('.item-group .item').forEach(function(resetItem) {  
        resetItem.style.transform = 'scale(1)';  
        resetItem.style.zIndex = ''; // 移除z-index，或者设置为默认值  
      });  
    });  
  });  