<template>
  <div class="crm-lang-form">
    <form class="forms-sample" enctype="multipart/form-data">
      <div class="form-group">
        <label>Ngôn ngữ</label>
        <vs-select class="w-100" v-model="objData.code">
          <vs-select-item :text="lang[0]" v-for="(lang,key) in allLanguages" :value="key" :key="key" />
        </vs-select>
      </div>
      <div class="form-group">
        <label>Tên hiển thị</label>
        <vs-input class="w-100" placeholder="Ví dụ: Tiếng Việt" v-model="objData.name" />
      </div>
      <div class="form-group">
        <label>Thứ tự hiển thị</label>
        <vs-input class="w-100" placeholder="1" v-model="objData.priority" />
      </div>
      <div class="form-group">
        <label>Cờ / biểu tượng</label>
        <image-upload type="avatar" v-model="objData.flagIcon"></image-upload>
      </div>
      <div class="form-group crm-lang-form-status">
        <label>Trạng thái</label>
        <vs-switch v-model="objData.status">
          <span slot="on">Hiện</span>
          <span slot="off">Ẩn</span>
        </vs-switch>
      </div>
      <div class="crm-lang-form-actions">
        <vs-button color="primary" type="filled" @click="handleSubmit()">Lưu lại</vs-button>
      </div>
    </form>
  </div>
</template>

<script>
import { required, email, minLength, sameAs } from "vuelidate/lib/validators";
import { mapActions, mapGetters } from "vuex";
export default {
  data() {
    return {
      objData: {
        code: '',
        name: '',
        priority: 1,
        status: 1,
        flagIcon:''
      },
      submitted: false,
    };
  },
  computed:{
      ...mapGetters(['allLanguages'])
  },
  validations: {
    objData: {
      code: { required },
      name: { required },
      priority:{ required }
    }
  },
  methods: {
    ...mapActions(["saveLanguage", "loadings"]),
    handleSubmit() {
      this.submitted = true;
      this.$v.$touch();
      if (this.$v.$invalid) {
        return;
      } else {
        this.saveLanguage(this.objData)
          .then(response => {
            this.$success('Thêm ngôn ngữ thành công');
            this.$emit("closePopup", false);
          })
          .catch(error => {
            this.$error(Object.values(error.response.data.errors)[0][0]);
          });
      }
    },
  }
};
</script>
