/**
 * Katrina Portfolio - Public JavaScript
 */
(function () {
    'use strict';

    // Mobile Navigation Toggle
    const navToggle = document.getElementById('nav-toggle');
    const navMenu = document.getElementById('nav-menu');
    const header = document.getElementById('site-header');

    if (navToggle && navMenu) {
        navToggle.addEventListener('click', function () {
            navToggle.classList.toggle('active');
            navMenu.classList.toggle('active');
        });

        navMenu.querySelectorAll('.nav-link').forEach(function (link) {
            link.addEventListener('click', function () {
                navToggle.classList.remove('active');
                navMenu.classList.remove('active');
            });
        });
    }

    // Header scroll effect
    if (header) {
        window.addEventListener('scroll', function () {
            header.classList.toggle('scrolled', window.scrollY > 50);
        });
    }

    // Active nav link
    const currentPath = window.location.pathname;
    document.querySelectorAll('.nav-link').forEach(function (link) {
        const href = link.getAttribute('href');
        if (href && (currentPath === new URL(href, window.location.origin).pathname || (currentPath === '/' && href.endsWith('/')))) {
            link.classList.add('active');
        }
    });

    // Auto-dismiss alerts
    document.querySelectorAll('.alert').forEach(function (alert) {
        setTimeout(function () {
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';
            alert.style.transition = 'all 0.3s ease';
            setTimeout(function () { alert.remove(); }, 300);
        }, 5000);
    });

    // Reactions
    const reactionsSection = document.querySelector('.reactions-section');
    if (reactionsSection) {
        const projectId = reactionsSection.dataset.projectId;
        const csrfToken = window.CSRF_TOKEN || '';
        const baseUrl = window.BASE_URL || '';

        reactionsSection.querySelectorAll('.reaction-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const type = btn.dataset.type;

                fetch(baseUrl + '/api/react/' + projectId, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-Token': csrfToken
                    },
                    body: JSON.stringify({ type: type, _csrf_token: csrfToken })
                })
                .then(function (res) { return res.json(); })
                .then(function (data) {
                    if (data.success) {
                        Object.keys(data.counts).forEach(function (key) {
                            const countEl = reactionsSection.querySelector('[data-type="' + key + '"] .reaction-count');
                            if (countEl) countEl.textContent = data.counts[key];
                        });
                        btn.classList.toggle('active', data.action === 'added');
                    }
                })
                .catch(function () {
                    console.error('Failed to submit reaction');
                });
            });
        });
    }

    // Copy Link
    document.querySelectorAll('.share-copy').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const url = btn.dataset.url;
            navigator.clipboard.writeText(url).then(function () {
                const original = btn.textContent;
                btn.textContent = 'Copied!';
                setTimeout(function () { btn.textContent = original; }, 2000);
            }).catch(function () {
                prompt('Copy this link:', url);
            });
        });
    });

    // Comment Form (AJAX)
    const commentForm = document.getElementById('comment-form');
    if (commentForm) {
        const slug = commentForm.dataset.slug;
        const messageEl = document.getElementById('comment-message');
        const commentsList = document.getElementById('comments-list');
        const baseUrl = window.BASE_URL || '';

        commentForm.addEventListener('submit', function (e) {
            e.preventDefault();

            const formData = new FormData(commentForm);
            const submitBtn = commentForm.querySelector('[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.textContent = 'Posting...';

            fetch(baseUrl + '/project/' + slug + '/comment', {
                method: 'POST',
                body: formData
            })
            .then(function (res) { return res.json(); })
            .then(function (data) {
                if (data.success) {
                    messageEl.textContent = data.message;
                    messageEl.className = 'form-message success';

                    const commentHtml =
                        '<div class="comment-item">' +
                        '<div class="comment-header">' +
                        '<strong>' + escapeHtml(data.comment.name) + '</strong>' +
                        '<time>' + data.comment.created_at + '</time>' +
                        '</div>' +
                        '<p>' + escapeHtml(data.comment.comment).replace(/\n/g, '<br>') + '</p>' +
                        '</div>';

                    if (commentsList) {
                        commentsList.insertAdjacentHTML('afterbegin', commentHtml);
                    }

                    commentForm.reset();
                } else {
                    messageEl.textContent = data.message;
                    messageEl.className = 'form-message error';
                }
            })
            .catch(function () {
                messageEl.textContent = 'Failed to post comment. Please try again.';
                messageEl.className = 'form-message error';
            })
            .finally(function () {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Post Comment';
            });
        });
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
})();
