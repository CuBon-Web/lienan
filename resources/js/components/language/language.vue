<template>
  <div class="row language-admin-page">
    <div class="col-md-12 grid-margin stretch-card">
      <div class="card">
        <div class="card-body">
          <crm-page-header
            title="Danh sách ngôn ngữ"
            description="Thêm mới hoặc cập nhật ngôn ngữ hiển thị trên website"
          >
            <vs-button type="filled" color="primary" @click="popupActivo=true">Thêm ngôn ngữ</vs-button>
          </crm-page-header>

          <crm-filter-bar class="crm-list-filter-bar">
            <div class="row w-100 crm-list-filter-row">
              <div class="col-12 col-md-4 mb-2">
                <vs-input
                  class="crm-list-filter-control crm-list-filter-keyword"
                  icon="search"
                  placeholder="Tìm theo tên ngôn ngữ"
                  v-model="objData.name"
                  @keyup="searchLanguage()"
                />
              </div>
            </div>
          </crm-filter-bar>

          <div class="table-responsive">
            <vs-table stripe :data="list" max-items="10" pagination>
              <template slot="thead">
                <vs-th>Cờ</vs-th>
                <vs-th>Mã ngôn ngữ</vs-th>
                <vs-th>Tên</vs-th>
                <vs-th>Thứ tự</vs-th>
                <vs-th>Trạng thái</vs-th>
                <vs-th>Hành động</vs-th>
              </template>
              <template slot-scope="{data}">
                <vs-tr :key="indextr" v-for="(tr, indextr) in data">
                  <vs-td>
                    <img
                      v-if="tr.flagIcon && !flagErrors[tr.code]"
                      class="language-flag"
                      :src="tr.flagIcon"
                      :alt="tr.name"
                      @error="$set(flagErrors, tr.code, true)"
                    />
                    <span v-else class="language-flag language-flag--empty">{{ (tr.code || '').slice(0, 2).toUpperCase() }}</span>
                  </vs-td>
                  <vs-td>
                    <span class="language-code">{{ tr.code }}</span>
                  </vs-td>
                  <vs-td>{{ tr.name }}</vs-td>
                  <vs-td>{{ tr.priority }}</vs-td>
                  <vs-td>
                    <span
                      class="crm-list-status-chip"
                      :class="tr.status == 1 ? 'crm-list-status-on' : 'crm-list-status-off'"
                    >{{ tr.status == 1 ? 'Hiển thị' : 'Ẩn' }}</span>
                  </vs-td>
                  <vs-td>
                    <div class="language-row-actions">
                      <vs-button vs-type="gradient" color="success" icon="edit" @click="editLang(tr.code)"></vs-button>
                      <vs-button
                        vs-type="gradient"
                        color="red"
                        icon="delete_forever"
                        @click="confirmDestroy(tr.code)"
                      ></vs-button>
                    </div>
                  </vs-td>
                </vs-tr>
              </template>
            </vs-table>
          </div>
        </div>
      </div>
    </div>

    <vs-popup class="crm-lang-popup" title="Thêm mới ngôn ngữ" :active.sync="popupActivo">
      <AddLanguage @closePopup="closePop($event)" />
    </vs-popup>
    <vs-popup class="crm-lang-popup" title="Cập nhật ngôn ngữ" :active.sync="popupEdit">
      <EditLanguage @closePopupEdit="closePopEdit($event)" :item="detailLang" />
    </vs-popup>
  </div>
</template>


<script>
import Swal from "sweetalert2";
import { mapActions } from "vuex";
import AddLanguage from "../layouts/modal/language/language";
import EditLanguage from "../layouts/modal/language/language_edit";
export default {
  data() {
    return {
      list: [],
      keyword: "",
      id_item: "",
      popupActivo: false,
      popupEdit:false,
      flagErrors: {},
      objData:{
        name:"",
        status:"",
        pageIndex:"",
        pageSize:"",
        keyword: "",
      },
      detailLang:{}
    };
  },
  components: { AddLanguage, EditLanguage },
  computed: {},
  watch: {},
  methods: {
    ...mapActions(["listLanguage","detailLanguage","destroyLanguage", "loadings"]),
    closePop(event) {
      this.listLanguages();
      this.popupActivo = event;
    },
    closePopEdit(event){
      this.listLanguages();
      this.popupEdit = event;
    },
    editLang(id){
      this.popupEdit=true
      this.detailLanguage({code:id}).then(response => {
        this.detailLang = response.data;
      })
      .catch(err => {
          this.detailLang = err.data;
        });
    },
    searchLanguage() {
      if (this.timer) {
        clearTimeout(this.timer);
        this.timer = null;
      }
      this.timer = setTimeout(() => {
          this.listLanguage(this.objData)
          .then(response => {
            this.list = response.data;
          });
      }, 800);
    },
    listLanguages() {
      this.loadings(true);
      this.listLanguage(this.objData)
        .then(response => {
          this.loadings(false);
          this.list = response.data;
        })
        .catch(err => {
          this.loadings(false);
          this.list = err.data;
        });
    },
    destroy(){
      this.loadings(true);
      this.destroyLanguage(this.id_item)
      .then(response => {
        this.listLanguages();
        this.loadings(false);
        this.$success('Xóa ngôn ngữ thành công');
      });
    },
    confirmDestroy(code){
      this.id_item = code;
      this.$vs.dialog({
        type:'confirm',
        color: 'danger',
        title: `Bạn có chắc chắn`,
        text: 'Xóa ngôn ngữ này',
        accept:this.destroy
      })
    }
  },
  mounted() {
    this.listLanguages();
  }
};
</script>
