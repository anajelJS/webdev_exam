(function () {
    'use strict';

    function isJsonResponse(response) {
        var type = response.headers.get('content-type') || '';
        return type.indexOf('application/json') !== -1;
    }

    function applyLikeState(form, liked, likeCount) {
        var button = form.querySelector('button.g-like');
        var icon = form.querySelector('.g-ico');
        var actionLabel = form.querySelector('.g-like__action');
        var countEl = form.querySelector('.g-like__count');

        if (!button || !icon || !actionLabel || !countEl) {
            return false;
        }

        form.action = liked ? 'posts/unlikePost.php' : 'posts/likePost.php';
        form.setAttribute('data-liked', liked ? '1' : '0');

        button.classList.toggle('is-liked', liked);
        button.setAttribute('aria-pressed', liked ? 'true' : 'false');

        icon.classList.remove('g-ico--like', 'g-ico--like-filled');
        icon.classList.add(liked ? 'g-ico--like-filled' : 'g-ico--like');

        actionLabel.textContent = liked ? 'Unlike' : 'Like';
        countEl.textContent = String(likeCount);

        return true;
    }

    function announce(form, liked, likeCount) {
        var live = document.getElementById('g-like-live');
        if (!live) {
            return;
        }

        live.textContent = liked
            ? 'Post liked. ' + likeCount + ' likes.'
            : 'Post unliked. ' + likeCount + ' likes.';
    }

    document.addEventListener('submit', function (event) {
        var form = event.target;

        if (!(form instanceof HTMLFormElement) || !form.classList.contains('g-like-form')) {
            return;
        }

        if (typeof window.fetch !== 'function' || typeof window.FormData !== 'function') {
            return;
        }

        event.preventDefault();

        if (form.getAttribute('data-pending') === '1') {
            return;
        }

        var button = form.querySelector('button.g-like');
        form.setAttribute('data-pending', '1');
        if (button) {
            button.disabled = true;
            button.setAttribute('aria-busy', 'true');
        }

        var body = new FormData(form);
        body.set('ajax', '1');

        fetch(form.action, {
            method: 'POST',
            body: body,
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
            .then(function (response) {
                if (!isJsonResponse(response)) {
                    throw new Error('non_json');
                }

                return response.json().then(function (data) {
                    return { response: response, data: data };
                });
            })
            .then(function (result) {
                var response = result.response;
                var data = result.data;

                if (!response.ok || !data || data.ok !== true) {
                    if (data && (data.error === 'unauthorized' || data.error === 'banned')) {
                        window.location.href = 'login.php';
                        return;
                    }

                    throw new Error((data && data.error) || 'request_failed');
                }

                if (typeof data.liked !== 'boolean' || typeof data.likeCount !== 'number') {
                    throw new Error('invalid_payload');
                }

                if (!applyLikeState(form, data.liked, data.likeCount)) {
                    throw new Error('dom_update_failed');
                }

                announce(form, data.liked, data.likeCount);
            })
            .catch(function () {
                var live = document.getElementById('g-like-live');
                if (live) {
                    live.textContent = 'Could not update like. Please try again.';
                }
            })
            .then(function () {
                form.setAttribute('data-pending', '0');
                if (button) {
                    button.disabled = false;
                    button.removeAttribute('aria-busy');
                }
            });
    });
}());
