document.addEventListener("DOMContentLoaded", function () {
    // ===== Show/Hide password toggle =====
    document.querySelectorAll(".ic.eye[data-toggle-for]").forEach((toggle) => {
        const input = document.getElementById(toggle.dataset.toggleFor);
        if (!input) return;
        const flip = () => {
            const isHidden = input.type === "password";
            input.type = isHidden ? "text" : "password";
            toggle.innerHTML = isHidden ? "&#128584;" : "&#128065;";
        };
        toggle.addEventListener("click", flip);
        toggle.addEventListener("keydown", (e) => {
            if (e.key === "Enter" || e.key === " ") {
                e.preventDefault();
                flip();
            }
        });
    });

    const tabBtns = document.querySelectorAll(".tab-btn");
    const tabContents = document.querySelectorAll(".tab-content");

    tabBtns.forEach((btn) => {
        btn.addEventListener("click", function () {
            const tab = this.dataset.tab;

            // Update buttons
            tabBtns.forEach((b) => b.classList.remove("active"));
            this.classList.add("active");

            // Update content
            tabContents.forEach((c) => c.classList.remove("active"));
            document.getElementById("tab-" + tab).classList.add("active");
        });
    });

    // បើ URL មាន #users ឬ #shop → បើក tab នោះ
    const hash = window.location.hash.replace("#", "");
    if (hash === "shop") {
        document.querySelector('[data-tab="shop"]')?.click();
    }

    // ===== Real-time User Management (AJAX) =====
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
    const createForm = document.getElementById("createUserForm");
    const userList = document.getElementById("userList");
    const userCount = document.getElementById("userCount");
    const createAlert = document.getElementById("createUserAlert");

    function showAlert(container, message, type) {
        container.innerHTML =
            '<div class="alert-' + (type === "error" ? "error" : "success") + '">' + message + "</div>";
        setTimeout(() => (container.innerHTML = ""), 4000);
    }

    function userCardHtml(u) {
        return (
            '<div class="user-card" id="user-row-' + u.id + '">' +
                '<div class="user-avatar">' + u.name.substring(0, 2).toUpperCase() + "</div>" +
                '<div class="user-info">' +
                    '<div class="user-name">' + u.name + "</div>" +
                    '<div class="user-email">' + u.email + "</div>" +
                    '<div class="user-meta">' +
                        '<span class="role-badge ' + (u.role === "cashier" ? "role-cashier" : "role-keeper") + '">' +
                            u.role_label +
                        "</span>" +
                        '<span class="phone">' + u.phone + "</span>" +
                    "</div>" +
                "</div>" +
                '<div class="user-actions">' +
                    '<button type="button" class="status-badge js-toggle-user ' + (u.is_active ? "active" : "inactive") + '" data-id="' + u.id + '">' +
                        (u.is_active ? "● Active" : "○ Off") +
                    "</button>" +
                    '<button type="button" class="btn-delete js-delete-user" data-id="' + u.id + '">🗑</button>' +
                "</div>" +
            "</div>"
        );
    }

    function updateUserCount(delta) {
        if (!userCount) return;
        userCount.textContent = parseInt(userCount.textContent, 10) + delta;
    }

    if (createForm) {
        createForm.addEventListener("submit", function (e) {
            e.preventDefault();

            const submitBtn = createForm.querySelector('button[type="submit"]');
            submitBtn.disabled = true;

            fetch(createForm.dataset.action || "/settings/users", {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": csrfToken,
                    Accept: "application/json",
                },
                body: new FormData(createForm),
            })
                .then((res) => res.json().then((data) => ({ status: res.status, data })))
                .then(({ status, data }) => {
                    if (status === 200 && data.success) {
                        document.getElementById("emptyUserMsg")?.remove();
                        userList.insertAdjacentHTML("afterbegin", userCardHtml(data.user));
                        updateUserCount(1);
                        createForm.reset();
                        showAlert(createAlert, data.message, "success");
                    } else if (status === 422) {
                        const messages = Object.values(data.errors || {}).flat().join("<br>");
                        showAlert(createAlert, messages || "ទិន្នន័យមិនត្រឹមត្រូវ", "error");
                    } else {
                        showAlert(createAlert, data.message || "មានបញ្ហា", "error");
                    }
                })
                .catch(() => showAlert(createAlert, "មិនអាចភ្ជាប់ទៅ server បានទេ", "error"))
                .finally(() => (submitBtn.disabled = false));
        });
    }

    if (userList) {
        userList.addEventListener("click", function (e) {
            const toggleBtn = e.target.closest(".js-toggle-user");
            const deleteBtn = e.target.closest(".js-delete-user");
            const unlockBtn = e.target.closest(".js-unlock-user");
            const lockBtn = e.target.closest(".js-lock-user");
            const editBtn = e.target.closest(".js-edit-user");

            if (lockBtn) {
                if (!confirm("ចាក់សោគណនីនេះ?")) return;
                const id = lockBtn.dataset.id;
                lockBtn.disabled = true;

                fetch("/settings/users/" + id + "/lock", {
                    method: "POST",
                    headers: { "X-CSRF-TOKEN": csrfToken, Accept: "application/json" },
                })
                    .then((res) => res.json())
                    .then((data) => {
                        if (data.success) {
                            const lockedBadge = document.createElement("button");
                            lockedBadge.type = "button";
                            lockedBadge.className = "status-badge locked js-unlock-user";
                            lockedBadge.dataset.id = id;
                            lockedBadge.textContent = "🔒 Locked — Unlock";
                            lockBtn.replaceWith(lockedBadge);
                        }
                    })
                    .finally(() => (lockBtn.disabled = false));
            }

            if (editBtn) {
                const modal = document.getElementById("editUserModal");
                const form = document.getElementById("editUserForm");
                form.dataset.id = editBtn.dataset.id;
                document.getElementById("editUserName").value = editBtn.dataset.name;
                form.reset();
                document.getElementById("editUserName").value = editBtn.dataset.name;
                document.getElementById("editUserAlert").innerHTML = "";
                modal.style.display = "flex";
            }

            if (unlockBtn) {
                const id = unlockBtn.dataset.id;
                unlockBtn.disabled = true;

                fetch("/settings/users/" + id + "/unlock", {
                    method: "POST",
                    headers: { "X-CSRF-TOKEN": csrfToken, Accept: "application/json" },
                })
                    .then((res) => res.json())
                    .then((data) => {
                        if (data.success) {
                            unlockBtn.remove();
                        }
                    })
                    .finally(() => (unlockBtn.disabled = false));
            }

            if (toggleBtn) {
                const id = toggleBtn.dataset.id;
                toggleBtn.disabled = true;

                fetch("/settings/users/" + id + "/toggle", {
                    method: "POST",
                    headers: { "X-CSRF-TOKEN": csrfToken, Accept: "application/json" },
                })
                    .then((res) => res.json())
                    .then((data) => {
                        if (data.success) {
                            toggleBtn.classList.toggle("active", data.is_active);
                            toggleBtn.classList.toggle("inactive", !data.is_active);
                            toggleBtn.textContent = data.is_active ? "● Active" : "○ Off";
                        }
                    })
                    .finally(() => (toggleBtn.disabled = false));
            }

            if (deleteBtn) {
                if (!confirm("លុប user នេះ?")) return;
                const id = deleteBtn.dataset.id;
                deleteBtn.disabled = true;

                fetch("/settings/users/" + id, {
                    method: "DELETE",
                    headers: { "X-CSRF-TOKEN": csrfToken, Accept: "application/json" },
                })
                    .then((res) => res.json().then((data) => ({ status: res.status, data })))
                    .then(({ status, data }) => {
                        if (status === 200 && data.success) {
                            document.getElementById("user-row-" + id)?.remove();
                            updateUserCount(-1);
                            if (!userList.querySelector(".user-card")) {
                                userList.insertAdjacentHTML(
                                    "beforeend",
                                    '<div class="empty" id="emptyUserMsg">មិនទាន់មាន user</div>'
                                );
                            }
                        } else {
                            alert(data.message || "មិនអាចលុបបានទេ");
                            deleteBtn.disabled = false;
                        }
                    })
                    .catch(() => {
                        alert("មិនអាចភ្ជាប់ទៅ server បានទេ");
                        deleteBtn.disabled = false;
                    });
            }
        });
    }

    // ===== Edit User modal =====
    const editModal = document.getElementById("editUserModal");
    const editForm = document.getElementById("editUserForm");
    const editAlert = document.getElementById("editUserAlert");

    function closeEditModal() {
        editModal.style.display = "none";
        editForm.reset();
        editAlert.innerHTML = "";
    }

    document.getElementById("closeEditUser")?.addEventListener("click", closeEditModal);
    document.getElementById("cancelEditUser")?.addEventListener("click", closeEditModal);

    editForm?.addEventListener("submit", function (e) {
        e.preventDefault();
        const id = editForm.dataset.id;
        const submitBtn = document.querySelector('button[form="editUserForm"]');
        submitBtn.disabled = true;

        fetch("/settings/users/" + id, {
            method: "PUT",
            headers: { "X-CSRF-TOKEN": csrfToken, Accept: "application/json" },
            body: new FormData(editForm),
        })
            .then((res) => res.json().then((data) => ({ status: res.status, data })))
            .then(({ status, data }) => {
                if (status === 200 && data.success) {
                    const row = document.getElementById("user-row-" + id);
                    if (row) {
                        row.querySelector(".user-name").textContent = data.name;
                        row.querySelector(".user-avatar").textContent = data.name.substring(0, 2).toUpperCase();
                    }
                    closeEditModal();
                } else if (status === 422) {
                    const messages = Object.values(data.errors || {}).flat().join("<br>");
                    showAlert(editAlert, messages || "ទិន្នន័យមិនត្រឹមត្រូវ", "error");
                } else {
                    showAlert(editAlert, data.message || "មានបញ្ហា", "error");
                }
            })
            .catch(() => showAlert(editAlert, "មិនអាចភ្ជាប់ទៅ server បានទេ", "error"))
            .finally(() => (submitBtn.disabled = false));
    });
});
