<?php
/**
 * XX支队网上派车管理系统 - 页面底部
 */
?>
    </div> <!-- 关闭 main-container -->
    
    <footer style="background-color: #2d3a1a; color: white; text-align: center; padding: 20px 0; margin-top: 50px;">
        <div style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
            <p>&copy; <?php echo date('Y'); ?> 梅州支队网上派车管理系统 - 版权所有   运维电话：536437</p>
        </div>
    </footer>
    
    <script>
        // 确认对话框
        function confirmAction(message) {
            return confirm(message);
        }
        
        // 显示消息
        function showMessage(message, type = 'info') {
            var alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-' + type;
            alertDiv.textContent = message;
            
            var container = document.querySelector('.main-container');
            container.insertBefore(alertDiv, container.firstChild);
            
            // 3秒后自动消失
            setTimeout(function() {
                alertDiv.remove();
            }, 3000);
        }
        
        // 返回上一页
        function goBack() {
            window.history.back();
        }
        
        // 打印页面
        function printPage() {
            window.print();
        }
    </script>
    
    <?php if (isset($extra_js)): ?>
        <?php echo $extra_js; ?>
    <?php endif; ?>
</body>
</html>