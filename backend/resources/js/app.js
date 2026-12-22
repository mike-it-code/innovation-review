import Quill from "quill";
import "quill/dist/quill.snow.css";

const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute("content") || "";

document.querySelectorAll("textarea[data-rich-editor]").forEach((textarea) => {
  const shell = document.createElement("div");
  const editor = document.createElement("div");
  shell.appendChild(editor);
  textarea.parentNode.insertBefore(shell, textarea);
  textarea.classList.add("hidden");

  const quill = new Quill(editor, {
    theme: "snow",
    placeholder: textarea.getAttribute("placeholder") || "Write the story…",
    modules: {
      toolbar: {
        container: [
          [{ header: [2, 3, false] }],
          ["bold", "italic", "underline"],
          [{ list: "ordered" }, { list: "bullet" }],
          ["blockquote", "link", "image"],
          ["clean"],
        ],
        handlers: {
          image() {
            const input = document.createElement("input");
            input.setAttribute("type", "file");
            input.setAttribute("accept", "image/jpeg,image/png,image/webp,image/avif");
            input.onchange = async () => {
              const file = input.files && input.files[0];
              if (!file) return;
              const form = new FormData();
              form.append("file", file);
              try {
                const response = await fetch("/admin/media/inline", {
                  method: "POST",
                  headers: { "X-CSRF-TOKEN": csrf, Accept: "application/json" },
                  body: form,
                });
                if (!response.ok) throw new Error("Upload failed");
                const data = await response.json();
                const range = quill.getSelection(true) || { index: quill.getLength() };
                quill.insertEmbed(range.index, "image", data.url, "user");
                quill.setSelection(range.index + 1, 0);
              } catch (error) {
                window.alert("That image could not be uploaded. Please check the file type and try again.");
              }
            };
            input.click();
          },
        },
      },
    },
  });

  if (textarea.value) {
    quill.clipboard.dangerouslyPasteHTML(textarea.value);
  }
  const form = textarea.closest("form");
  if (form) {
    form.addEventListener("submit", () => {
      textarea.value = quill.root.innerHTML;
    });
  }
});

document.querySelectorAll("[data-confirm]").forEach((form) => {
  form.addEventListener("submit", (event) => {
    if (!window.confirm(form.getAttribute("data-confirm") || "Are you sure?")) {
      event.preventDefault();
    }
  });
});
