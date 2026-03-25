const contentElement = document.getElementById('content');  
const loadingIndicator = document.getElementById('loading-indicator');  
let currentPage = 1; // 初始页码  
const itemsPerPage = 10; // 每页显示的数量  
  
// 模拟数据数组  
let items = Array.from({length: 100}, (_, i) => `Item ${i + 1}`);  
  
// 加载更多内容的函数  
function loadMoreContent() {  
    if (currentPage * itemsPerPage >= items.length) {  
        // 如果没有更多内容，可以隐藏加载提示或显示消息  
        loadingIndicator.textContent = 'No more content to load.';  
        loadingIndicator.style.display = 'block';  
        return;  
    }  
  
    loadingIndicator.style.display = 'block'; // 显示加载提示  
  
    // 模拟异步请求（这里使用setTimeout）  
    setTimeout(() => {  
        const startIndex = (currentPage - 1) * itemsPerPage;  
        const endIndex = startIndex + itemsPerPage;  
        const newItems = items.slice(startIndex, endIndex);  
  
        // 每个item是<p>标签  
        newItems.forEach(item => {  
            const paragraph = document.createElement('p');  
            paragraph.textContent = item;  
            contentElement.appendChild(paragraph);  
        });  
  
        currentPage++; // 更新页码  
        loadingIndicator.style.display = 'none'; // 隐藏加载提示  
    }, 1000); // 请求需要1秒  
}  
  
// 监听滚动事件  
window.addEventListener('scroll', function() {  
    if (window.innerHeight + window.scrollY >= document.body.offsetHeight - 100) {  
        // 接近页面底部时加载更多内容  
        loadMoreContent();  
    }  
});  
  
// 初始加载一些内容（可选）  
loadMoreContent(); // 首次加载时调用，展示一些内容