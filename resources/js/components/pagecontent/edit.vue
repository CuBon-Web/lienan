<template>
  <div>
      <h3 class="page-title">Chỉnh sửa trang nội dung</h3>
      <div class="row">
        <div class="col-md-8 grid-margin stretch-card">
          <div class="card">
            <div class="card-body">
              <div class="form-group">
                <label>Tên trang nội dung</label>
                <vs-input
                  type="text"
                  size="default"
                  placeholder="Tên bài viết"
                  class="w-100"
                  v-model="objData.title[0].content"
                />
                <multilingual-fields
                  v-model="objData.title"
                  :languages="lang"
                  field-type="input"
                />
                <div v-if="submitted && !primaryText(objData.title)" class="noti-err">Title không để trống</div>
              </div>
              <div class="form-group">
                <label>Nội dung</label>
                <TinyMce v-model="objData.content[0].content" />
                <multilingual-fields
                  v-model="objData.content"
                  :languages="lang"
                  field-type="editor"
                />
                <div v-if="submitted && !primaryText(objData.content)" class="noti-err">Nội dung không để trống</div>
              </div>
              <div class="form-group">
                <label>Mô tả ngắn</label>
                <TinyMce v-model="objData.description[0].content" />
                <multilingual-fields
                  v-model="objData.description"
                  :languages="lang"
                  field-type="editor"
                />
                <div v-if="submitted && !primaryText(objData.description)" class="noti-err">Nội dung không để trống</div>
              </div>
              <div class="form-group">
                <label>Ảnh đại diện</label>
                <ImageMulti v-model="objData.image" :title="'trang-noi-dung'"/> 
              </div>
              <vs-button color="primary" @click="addPagecontent">Lưu</vs-button>
            </div>
          </div>
          
        </div>
        <div class="col-md-4 grid-margin stretch-card">
          <div class="card">
            <div class="card-body">
              <div class="form-group">
                <label>Trạng thái</label>
                <vs-select v-model="objData.status"
                  >
                      <vs-select-item  value="1" text="Hiện" />
                      <vs-select-item  value="0" text="Ẩn" />
                    </vs-select>
              </div>
              <div class="form-group">
                <label>Danh mục</label>
                <vs-select v-model="objData.type"
                  >
                      <vs-select-item  value="ve-chung-toi" text="Về Chúng Tôi" /> 
                      <vs-select-item  value="ho-tro-khanh-hang" text="Hỗ trợ khách hàng" />   
                    </vs-select>
              </div>
            </div>
          </div>
        </div>
        
      </div>
    <!-- content-wrapper ends -->
  </div>
</template>


<script>
import { mapActions } from "vuex";
import TinyMce from "../_common/tinymce";
import ImageMulti from "../_common/upload_image_multi";
import { alignLangEntries } from "../../utils/multilingual";
export default {
  name: "product",
  data() {
    return {
      submitted: false,
      lang:[],
      objData: {
        language:this.$route.params.language || "vi",
        quiz_id: this.$route.params.quiz_id,
        title: [{ lang_code: "vi", content: "" }],
        content: [{ lang_code: "vi", content: "" }],
        description: [{ lang_code: "vi", content: "" }],
        status: "",
        image: [],
        type:'ve-chung-toi'
      }
    };
  },
  components: {
    TinyMce,ImageMulti
  },
  computed: {},
  watch: {},
  methods: {
    ...mapActions(["savePageContent", "loadings","listLanguage","getInfoPagecontent"]),
    primaryText(entries) {
      if (Array.isArray(entries)) {
        return ((entries[0] && entries[0].content) || "").toString().replace(/<[^>]*>/g, "").trim();
      }
      return (entries || "").toString().replace(/<[^>]*>/g, "").trim();
    },
    parseImage(value) {
      if (Array.isArray(value)) {
        return value;
      }
      if (!value) {
        return [];
      }
      try {
        const parsed = JSON.parse(value);
        return Array.isArray(parsed) ? parsed : [];
      } catch (e) {
        return [];
      }
    },
    syncLangFields() {
      if (!this.lang.length) {
        return;
      }
      this.objData.title = alignLangEntries(this.objData.title, this.lang);
      this.objData.content = alignLangEntries(this.objData.content, this.lang);
      this.objData.description = alignLangEntries(this.objData.description, this.lang);
    },
    addPagecontent(){
      this.submitted = true;
      if (!this.primaryText(this.objData.title) || !this.primaryText(this.objData.content) || !this.primaryText(this.objData.description)) {
        return;
      }else{
        this.loadings(true);
        this.savePageContent(this.objData).then(response => {
          this.loadings(false);
          this.$router.push({name:'pageContent'});
          this.$success('Cập nhật trang nội dung thành công');
        }).catch(error => {
          this.loadings(false);
          this.$error('Cập nhật trang nội dung thất bại');
        })
      }
    },
    editById() {
      this.loadings(true);
      this.getInfoPagecontent(this.objData).then(response => {
        this.loadings(false);
        if(response.data == null){
          this.objData ={
                    language:this.objData.language,
                    quiz_id: this.$route.params.quiz_id,
                    title: [{ lang_code: "vi", content: "" }],
                    content: [{ lang_code: "vi", content: "" }],
                    description: [{ lang_code: "vi", content: "" }],
                    status: "",
                    image: [],
                    type:'ve-chung-toi'
                  }
        }else{
          this.objData = response.data;
          this.objData.quiz_id = this.$route.params.quiz_id;
          this.objData.title = alignLangEntries(response.data.title, this.lang);
          this.objData.content = alignLangEntries(response.data.content, this.lang);
          this.objData.description = alignLangEntries(response.data.description, this.lang);
          this.objData.image = this.parseImage(response.data.image);
          this.syncLangFields();
        }
      }).catch(error => {
        this.loadings(false);
      });
    },
    listLang(){
      this.listLanguage().then(response => {
        this.lang  = response.data || [];
        this.syncLangFields();
      }).catch(error => {

      })
    }
  },
  mounted() {
    this.listLang();
    this.editById();
  }
};
</script>
