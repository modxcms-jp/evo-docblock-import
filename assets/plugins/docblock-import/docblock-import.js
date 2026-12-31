(function () {
    'use strict';

    // 最初の DocBlock を読む。1 行目が名前、2 行目が説明、以降は「@タグ 値」か「@internal @タグ 値」
    function parse(source) {
        const block = /\/\*\*([\s\S]*?)\*\//.exec(source);
        if (!block) return null;
        const lines = block[1].split(/\r?\n/)
            .map((line) => line.replace(/^\s*\*?\s*/, '').trim())
            .filter((line) => line !== '');
        const data = {name: '', description: '', tags: {}};
        const texts = [];
        lines.forEach((line) => {
            const tag = /^(?:@internal\s+)?@([A-Za-z_]+)\s+(.+)$/.exec(line);
            if (tag) {
                data.tags[tag[1]] = tag[2];
            } else if (!line.startsWith('@')) {
                texts.push(line);
            }
        });
        data.name = texts[0] || '';
        data.description = texts[1] || '';
        return data;
    }

    function setValue(field, value) {
        if (field && value) field.value = value;
    }

    // このサイトに無いイベントの名前を返す
    function selectEvents(form, list) {
        const boxes = Array.from(form.querySelectorAll('input[name="sysevents[]"]'));
        const names = list.split(',').map((name) => name.trim()).filter((name) => name !== '');
        boxes.forEach((box) => {
            box.checked = names.includes(box.id);
        });
        return names.filter((name) => !boxes.some((box) => box.id === name));
    }

    function selectCategory(form, name) {
        const select = form.querySelector('[name="categoryid"]');
        const option = Array.from(select.options).find((item) => item.value !== '-1' && item.text.trim() === name);
        if (option) {
            select.value = option.value;
            EvoElementCategory.sync(form);
        } else {
            EvoElementCategory.useNew(form, name);
        }
    }

    Evo.ready(function () {
        const button = document.getElementById('docblockImport');
        const code = document.getElementById('phptextarea');
        if (!button || !code || code.readOnly) return;
        const form = button.form;

        button.addEventListener('click', function () {
            const data = parse(code.value);
            if (!data) {
                EvoDialog.alert(button.dataset.none);
                return;
            }
            setValue(form.querySelector('[name="name"]'), data.name);
            setValue(form.querySelector('[name="description"]'), data.description);
            form.querySelector('[name="docblock_properties"]').value = data.tags.properties || '';
            const unknown = data.tags.events ? selectEvents(form, data.tags.events) : [];
            if (data.tags.modx_category) {
                selectCategory(form, data.tags.modx_category.trim());
            }
            window.documentDirty = true;
            if (unknown.length) {
                EvoDialog.alert(Evo.escapeHtml(button.dataset.unknown + unknown.join(', ')));
            } else {
                EvoNotice.show(button.dataset.done);
            }
        });

        const header = code.closest('.code-editor').querySelector('.code-editor-options');
        header.prepend(button);
        button.hidden = false;
    });
})();
