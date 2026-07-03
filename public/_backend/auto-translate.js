(function () {
    var TARGET_LANG = 'bn';
    var MAX_CHUNK = 1200;
    var MAX_RETRIES = 3;

    function sleep(ms) {
        return new Promise(function (resolve) { setTimeout(resolve, ms); });
    }

    var BANGLA_DIGITS = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];

    function toBanglaDigits(text) {
        return text.replace(/[0-9]/g, function (d) { return BANGLA_DIGITS[d]; });
    }

    function translateTextOnce(text) {
        var url = 'https://translate.googleapis.com/translate_a/single?client=gtx&sl=en&tl=' + TARGET_LANG + '&dt=t&q=' + encodeURIComponent(text);

        return fetch(url)
            .then(function (res) {
                if (!res.ok) {
                    throw new Error('Translation service responded with HTTP ' + res.status);
                }
                return res.json();
            })
            .then(function (data) {
                if (!data || !data[0]) {
                    return text;
                }

                return data[0].map(function (part) { return part[0] || ''; }).join('');
            });
    }

    async function translateText(text) {
        var lastErr;

        for (var attempt = 1; attempt <= MAX_RETRIES; attempt++) {
            try {
                return toBanglaDigits(await translateTextOnce(text));
            } catch (err) {
                lastErr = err;

                if (attempt < MAX_RETRIES) {
                    await sleep(attempt * 700);
                }
            }
        }

        throw lastErr;
    }

    var INLINE_FORMAT_TAGS = /^(span|font|b|i|u|strong|em|mark)$/i;
    var BLOCK_TAGS = /^(p|div|li|h1|h2|h3|h4|h5|h6|blockquote)$/i;

    function escapeHtml(str) {
        var div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    }

    function getAttrs(el) {
        var attrs = {};
        Array.prototype.forEach.call(el.attributes, function (a) { attrs[a.name] = a.value; });
        return attrs;
    }

    function buildAttrString(attrs) {
        return Object.keys(attrs || {}).map(function (k) {
            return ' ' + k + '="' + String(attrs[k]).replace(/"/g, '&quot;') + '"';
        }).join('');
    }

    // Descends through a chain of formatting elements (e.g. <span style="color:red"><strong>text</strong></span>)
    // that wrap the ENTIRE content of a block, so the translated text can be re-wrapped in the same tags.
    function unwrapFormattingChain(node) {
        var wrap = [];

        while (node.nodeType === 1 && INLINE_FORMAT_TAGS.test(node.tagName) &&
               node.childNodes.length === 1 && node.childNodes[0].nodeType === 1) {
            wrap.push({ tag: node.tagName.toLowerCase(), attrs: getAttrs(node) });
            node = node.childNodes[0];
        }

        if (node.nodeType === 1 && INLINE_FORMAT_TAGS.test(node.tagName)) {
            wrap.push({ tag: node.tagName.toLowerCase(), attrs: getAttrs(node) });
        }

        return { wrap: wrap, text: node.textContent.trim() };
    }

    // Parses HTML into a list of block-level "paragraphs", capturing the block tag/attrs
    // plus any inline formatting (color, bold, etc.) that wraps the block's entire content,
    // so translation can rebuild the same styling around the translated text.
    function parseBlocks(html) {
        var container = document.createElement('div');
        container.innerHTML = html;
        var blocks = [];

        Array.prototype.forEach.call(container.childNodes, function (node) {
            if (node.nodeType === 3) {
                var text = node.textContent.trim();
                if (text) {
                    blocks.push({ tag: 'p', attrs: {}, wrap: [], text: text });
                }
                return;
            }

            if (node.nodeType !== 1 || /^(img|br|hr)$/i.test(node.tagName)) {
                return;
            }

            var isBlockTag = BLOCK_TAGS.test(node.tagName);
            var tagName = isBlockTag ? node.tagName.toLowerCase() : 'p';
            var attrs = isBlockTag ? getAttrs(node) : {};
            var unwrapped = unwrapFormattingChain(node);

            if (unwrapped.text) {
                blocks.push({ tag: tagName, attrs: attrs, wrap: unwrapped.wrap, text: unwrapped.text });
            }
        });

        return blocks;
    }

    function wrapBlockHtml(block, translatedText) {
        var openTags = '';
        var closeTags = '';

        block.wrap.forEach(function (w) {
            openTags += '<' + w.tag + buildAttrString(w.attrs) + '>';
            closeTags = '</' + w.tag + '>' + closeTags;
        });

        var inner = openTags + escapeHtml(translatedText) + closeTags;

        return '<' + block.tag + buildAttrString(block.attrs) + '>' + inner + '</' + block.tag + '>';
    }

    function chunkParagraphs(paragraphs) {
        var chunks = [];
        var current = [];
        var len = 0;

        paragraphs.forEach(function (p) {
            if (current.length && (len + p.length + 1) > MAX_CHUNK) {
                chunks.push(current);
                current = [];
                len = 0;
            }

            current.push(p);
            len += p.length + 1;
        });

        if (current.length) {
            chunks.push(current);
        }

        return chunks;
    }

    async function translateHtml(html, onProgress) {
        var blocks = parseBlocks(html);

        if (!blocks.length) {
            return html;
        }

        var chunks = chunkParagraphs(blocks.map(function (b) { return b.text; }));
        var translatedTexts = [];

        for (var i = 0; i < chunks.length; i++) {
            if (onProgress) {
                onProgress(i + 1, chunks.length);
            }

            var joined = chunks[i].join('\n');

            try {
                var translated = await translateText(joined);
                translatedTexts = translatedTexts.concat(
                    translated.split('\n').map(function (s) { return s.trim(); }).filter(function (s) { return s.length > 0; })
                );
            } catch (err) {
                console.error('Auto-translate: chunk failed, keeping original text for this part.', err);
                translatedTexts = translatedTexts.concat(chunks[i]);
            }

            if (i < chunks.length - 1) {
                await sleep(400);
            }
        }

        // If translation didn't return exactly one line per block (can happen), fall back
        // to the original text for any block we can't confidently map back.
        return blocks.map(function (b, idx) {
            var text = idx < translatedTexts.length ? translatedTexts[idx] : b.text;
            return wrapBlockHtml(b, text);
        }).join('');
    }

    function setFieldValue(targetId, isWysiwyg, value) {
        var el = document.getElementById(targetId);

        if (el) {
            el.value = value;
        }

        if (isWysiwyg && window.jQuery && jQuery.fn.summernote) {
            jQuery('#' + targetId).summernote('code', value);
        }
    }

    function getFieldValue(sourceId, isWysiwyg) {
        var el = document.getElementById(sourceId);

        if (isWysiwyg && window.jQuery && jQuery.fn.summernote && el) {
            var code = jQuery('#' + sourceId).summernote('code');

            if (typeof code === 'string') {
                return code;
            }
        }

        return (el && typeof el.value === 'string') ? el.value : '';
    }

    document.addEventListener('click', function (e) {
        var btn = e.target.closest('.auto-translate-section-btn');

        if (!btn) {
            return;
        }

        e.preventDefault();

        var pairs;

        try {
            pairs = JSON.parse(btn.dataset.pairs || '[]');
        } catch (err) {
            console.error('Auto-translate: invalid field configuration.', err);
            return;
        }

        if (!pairs.length) {
            return;
        }

        var originalHtml = btn.innerHTML;
        btn.disabled = true;

        var translatedCount = 0;
        var failedFields = [];
        var noTextFields = [];
        var chain = Promise.resolve();

        pairs.forEach(function (pair, index) {
            chain = chain.then(function () {
                var sourceValue;

                try {
                    sourceValue = getFieldValue(pair.source, !!pair.sourceWysiwyg);
                } catch (err) {
                    console.error('Auto-translate: failed to read field "' + pair.source + '".', err);
                    return;
                }

                if (!sourceValue || !sourceValue.trim()) {
                    return;
                }

                if (!sourceValue.replace(/<[^>]*>/g, '').trim()) {
                    if (!pair.sourceWysiwyg) {
                        noTextFields.push(pair.source);
                        return;
                    }

                    if (!/<img\b|<iframe\b|<video\b/i.test(sourceValue)) {
                        noTextFields.push(pair.source);
                        return;
                    }
                }

                btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Translating ' + (index + 1) + '/' + pairs.length + '...';

                var work = pair.sourceWysiwyg
                    ? translateHtml(sourceValue)
                    : translateText(sourceValue);

                return work.then(function (result) {
                    setFieldValue(pair.target, !!pair.targetWysiwyg, result);
                    translatedCount++;
                }).catch(function (err) {
                    failedFields.push(pair.source);
                    setFieldValue(pair.target, !!pair.targetWysiwyg, sourceValue);
                    console.error('Auto-translate: failed to translate field "' + pair.source + '".', err);
                });
            });
        });

        chain.then(function () {
            var messages = [];

            if (failedFields.length) {
                messages.push('Translation failed for: ' + failedFields.join(', ') + '. The original English text was copied into those fields - please edit them to Bangla manually or click Auto Translate again.');
            }

            if (noTextFields.length) {
                messages.push('No plain text to translate in: ' + noTextFields.join(', ') + '. Please add English text to these fields first (a map embed or an image alone cannot be translated).');
            }

            if (!translatedCount && !messages.length) {
                alert('No English fields had content to translate. Please fill them in first, then click Auto Translate again.');
            } else if (messages.length) {
                alert(messages.join('\n\n'));
            }
        }).catch(function (err) {
            console.error('Auto-translate failed.', err);
            alert('Auto-translate failed. Please try again or enter the Bangla text manually.\n(' + err.message + ')');
        }).finally(function () {
            btn.disabled = false;
            btn.innerHTML = originalHtml;
        });
    });
})();
