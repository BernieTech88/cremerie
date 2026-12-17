const imageFields = document.querySelector("#image-fields");
const addImageButton = document.querySelector("#add-image");

if (imageFields && addImageButton) {
    const template = imageFields.querySelector(".image-field")
        .cloneNode(true);

    function updateFields() {
        const fields = imageFields.querySelectorAll(".image-field");

        fields.forEach(function (field, index) {
            const number = index + 1;
            const input = field.querySelector("input");
            const label = field.querySelector("label");
            const preview = field.querySelector("img");
            const removeButton = field.querySelector(".image-remove");

            input.id = `shop-image-${number}`;
            label.htmlFor = input.id;
            label.textContent = `URL de la photo ${number}`;
            preview.alt = `Aperçu de la photo ${number}`;

            removeButton.textContent = fields.length === 1
                ? "Effacer cette photo"
                : "Retirer cette photo";
        });

        addImageButton.disabled = fields.length >= 3;
    }

    function setupField(field) {
        const input = field.querySelector("input");
        const preview = field.querySelector("img");
        const message = field.querySelector(".image-message");
        const removeButton = field.querySelector(".image-remove");

        let timer;
        let currentPreview = 0;

        function showPreview() {
            const requestId = ++currentPreview;
            const value = input.value.trim();

            input.setCustomValidity("");
            preview.hidden = true;
            preview.removeAttribute("src");
            message.textContent = "";

            if (!value) {
                return;
            }

            let url;

            try {
                url = new URL(value);

                if (!["http:", "https:"].includes(url.protocol)) {
                    throw new Error("Protocole invalide");
                }
            } catch (error) {
                const text = "Veuillez saisir une URL http ou https valide.";
                input.setCustomValidity(text);
                message.textContent = text;
                return;
            }

            message.textContent = "Chargement de l’aperçu…";

            const image = new Image();

            image.onload = function () {
                if (requestId !== currentPreview) {
                    return;
                }

                preview.src = image.src;
                preview.hidden = false;
                message.textContent = "";
            };

            image.onerror = function () {
                if (requestId !== currentPreview) {
                    return;
                }

                message.textContent =
                    "Image impossible à afficher. Vérifiez l’URL.";
            };

            image.src = url.href;
        }

        input.addEventListener("input", function () {
            clearTimeout(timer);
            currentPreview++;

            preview.hidden = true;
            input.setCustomValidity("");
            message.textContent = "";

            timer = setTimeout(showPreview, 400);
        });

        removeButton.addEventListener("click", function () {
            clearTimeout(timer);
            currentPreview++;

            if (imageFields.children.length > 1) {
                field.remove();
            } else {
                input.value = "";
                showPreview();
            }

            updateFields();
        });

        showPreview();
    }

    addImageButton.addEventListener("click", function () {
        if (imageFields.children.length >= 3) {
            return;
        }

        const field = template.cloneNode(true);

        field.querySelector("input").value = "";
        field.querySelector("img").removeAttribute("src");
        field.querySelector("img").hidden = true;
        field.querySelector(".image-message").textContent = "";

        imageFields.append(field);
        setupField(field);
        updateFields();

        field.querySelector("input").focus();
    });

    imageFields.querySelectorAll(".image-field").forEach(setupField);
    updateFields();
}