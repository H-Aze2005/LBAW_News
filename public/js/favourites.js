document.addEventListener('DOMContentLoaded', function() {
    const articlesTab = document.getElementById('articles-tab');
    const commentsTab = document.getElementById('comments-tab');
    const articlesSection = document.getElementById('articles-section');
    const commentsSection = document.getElementById('comments-section');

    articlesTab.addEventListener('click', function() {
        articlesTab.classList.add('border-orange-500', 'text-orange-500');
        articlesTab.classList.remove('border-transparent', 'text-gray-600');
        commentsTab.classList.remove('border-orange-500', 'text-orange-500');
        commentsTab.classList.add('border-transparent', 'text-gray-600');
        
        articlesSection.classList.remove('hidden');
        commentsSection.classList.add('hidden');
    });

    commentsTab.addEventListener('click', function() {
        commentsTab.classList.add('border-orange-500', 'text-orange-500');
        commentsTab.classList.remove('border-transparent', 'text-gray-600');
        articlesTab.classList.remove('border-orange-500', 'text-orange-500');
        articlesTab.classList.add('border-transparent', 'text-gray-600');
        commentsSection.classList.remove('hidden');
        articlesSection.classList.add('hidden');
    });
});