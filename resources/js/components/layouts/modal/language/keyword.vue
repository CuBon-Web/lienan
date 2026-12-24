<template>
  <div class="crm-lang-form">
    <form class="forms-sample" enctype="multipart/form-data">
      <div class="form-group">
        <label>Từ khóa</label>
        <vs-input class="w-100" placeholder="Ví dụ: home.about.title" v-model="objData.languageKey" />
      </div>
      <div class="form-group">
        <label>Hiển thị mặc định</label>
        <vs-input class="w-100" placeholder="Nội dung mặc định" v-model="objData.languageDefaultValue" />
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
          languageKey: '',
          languageDefaultValue: '',
      },
      submitted: false,
    };
  },
  computed:{
      ...mapGetters(['allLanguages'])
  },
  validations: {
    objData: {
      languageKey: { required },
      languageDefaultValue: { required }
    }
  },
  methods: {
    ...mapActions(["saveLanguageStatic", "loadings"]),
    handleSubmit() {
      this.submitted = true;
      this.$v.$touch();
      if (this.$v.$invalid) {
        return;
      } else {
        this.saveLanguageStatic(this.objData)
          .then(response => {
            this.$success('Thêm mới thành công');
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
