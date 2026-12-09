<template>
  <div class="container mt-4">
    <h2 class="mb-3">แสดงข้อมูลติดต่อเรา</h2>
    <div class="mb-3">
      <button class="btn btn-primary" @click="openAddModal">Add+</button>
    </div>

    <table class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr>
          <th>ลำดับที่</th>
          <th>หัวข้อ</th>
          <th>รายละเอียด</th>
          <th>ชื่อ-นามสกุล</th>
          <th>อีเมล</th>
          <th>แก้ไข/ลบ</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="(item, index) in contacts" :key="item.contact_id">
          <td>{{ index + 1 }}</td>
          <td>{{ item.subject }}</td>
          <td>{{ item.detail }}</td>
          <td>{{ item.fullname }}</td>
          <td>{{ item.email }}</td>
          <td>
            <button class="btn btn-warning btn-sm" @click="openEditModal(item)">แก้ไข</button>
            |
            <button class="btn btn-danger btn-sm" @click="deleteContact(item.contact_id)">ลบ</button>
          </td>
        </tr>
      </tbody>
    </table>

    <div v-if="loading" class="text-center"><p>กำลังโหลดข้อมูล...</p></div>
    <div v-if="error" class="alert alert-danger">{{ error }}</div>

    <div class="modal fade" id="contactModal" tabindex="-1">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">{{ isEditMode ? "แก้ไขข้อมูลติดต่อ" : "เพิ่มข้อมูลติดต่อ" }}</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <form @submit.prevent="saveContact">
              <div class="mb-3">
                <label class="form-label">หัวข้อ</label>
                <input v-model="editContact.subject" type="text" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">รายละเอียด</label>
                <input v-model="editContact.detail" type="text" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">ชื่อ-นามสกุล</label>
                <input v-model="editContact.fullname" type="text" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">อีเมล</label>
                <input v-model="editContact.email" type="email" class="form-control" required>
              </div>
              <button type="submit" class="btn btn-success">
                {{ isEditMode ? "บันทึกการแก้ไข" : "เพิ่มข้อมูล" }}
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, onMounted } from "vue";

export default {
  name: "ContactList",
  setup() {
    const contacts = ref([]);
    const loading = ref(true);
    const error = ref(null);
    const editContact = ref({});
    const isEditMode = ref(false);
    let contactModal = null;
    const apiUrl = "http://localhost/week3_68702319/week3_68702319/php_api/contact_crud.php";

    const fetchContacts = async () => {
      try {
        const response = await fetch(apiUrl);
        const result = await response.json();
        if (result.success) contacts.value = result.data;
        else error.value = result.message;
      } catch (err) {
        error.value = err.message;
      } finally {
        loading.value = false;
      }
    };

    onMounted(() => {
      fetchContacts();
      contactModal = new window.bootstrap.Modal(document.getElementById("contactModal"));
    });

    const openAddModal = () => {
      isEditMode.value = false;
      editContact.value = { subject: "", detail: "", fullname: "", email: "" };
      contactModal.show();
    };

    const openEditModal = (contact) => {
      isEditMode.value = true;
      editContact.value = { ...contact };
      contactModal.show();
    };

    const saveContact = async () => {
      const method = isEditMode.value ? "PUT" : "POST";
      try {
        const response = await fetch(apiUrl, {
          method,
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify(editContact.value)
        });
        const result = await response.json();
        alert(result.message);
        if (result.success) {
          contactModal.hide();
          fetchContacts();
        }
      } catch (err) {
        alert("เกิดข้อผิดพลาด: " + err.message);
      }
    };

    const deleteContact = async (id) => {
      if (!confirm("คุณต้องการลบข้อมูลนี้ใช่หรือไม่?")) return;
      try {
        const response = await fetch(apiUrl, {
          method: "DELETE",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({ contact_id: id })
        });
        const result = await response.json();
        if (result.success) {
          contacts.value = contacts.value.filter(item => item.contact_id !== id);
        }
        alert(result.message);
      } catch (err) {
        alert("เกิดข้อผิดพลาด: " + err.message);
      }
    };

    return {
      contacts,
      loading,
      error,
      editContact,
      isEditMode,
      openAddModal,
      openEditModal,
      saveContact,
      deleteContact
    };
  }
};
</script>