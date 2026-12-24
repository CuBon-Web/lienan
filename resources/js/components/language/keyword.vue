<template>
  <div class="row language-admin-page">
    <div class="col-md-12 grid-margin stretch-card">
      <div class="card">
        <div class="card-body">
          <crm-page-header
            title="Từ khóa"
            description="Cập nhật bản dịch giao diện theo từng ngôn ngữ"
          >
            <vs-button type="border" color="primary" @click="popupActivo=true">Thêm từ khóa</vs-button>
            <vs-button type="filled" color="primary" @click="editLanguageStaticByLang">Lưu thay đổi</vs-button>
          </crm-page-header>

          <crm-filter-bar class="crm-list-filter-bar">
            <div class="row w-100 crm-list-filter-row">
              <div class="col-12 col-md-4 mb-2">
                <vs-input
                  class="crm-list-filter-control crm-list-filter-keyword"
                  icon="search"
                  placeholder="Tìm từ khóa hoặc nội dung"
                  v-model="keyword"
                />
              </div>
              <div class="col-12 col-md-8 mb-2 d-flex align-items-center">
                <span class="language-keyword-count">{{ filteredKeywords.length }} từ khóa</span>
              </div>
            </div>
          </crm-filter-bar>

          <div class="table-responsive language-keyword-table">
            <vs-table stripe :data="filteredKeywords" max-items="15" pagination>
              <template slot="thead">
                <vs-th>STT</vs-th>
                <vs-th>Từ khóa</vs-th>
                <vs-th v-for="lang in list" :key="'head-' + lang.code">{{ lang.name }}</vs-th>
              </template>
              <template slot-scope="{data}">
                <vs-tr v-for="(item, index) in data" :key="item.info.languageKey">
                  <vs-td>{{ index + 1 }}</vs-td>
                  <vs-td>
                    <div class="language-keyword-key">{{ item.info.languageKey }}</div>
                    <div class="language-keyword-default" v-if="item.info.languageDefaultValue">
                      {{ item.info.languageDefaultValue }}
                    </div>
                  </vs-td>
                  <vs-td v-for="lang in list" :key="item.info.languageKey + '-' + lang.code">
                    <vs-textarea
                      v-if="isLongValue(item.lang[lang.code])"
                      class="language-keyword-textarea"
                      v-model="item.lang[lang.code]"
                    />
                    <vs-input
                      v-else
                      class="language-keyword-input"
                      v-model="item.lang[lang.code]"
                    />
                  </vs-td>
                </vs-tr>
              </template>
            </vs-table>
          </div>
        </div>
      </div>
    </div>

    <vs-popup class="crm-lang-popup" title="Thêm từ khóa" :active.sync="popupActivo">
      <AddKeyword @closePopup="closePop($event)" />
    </vs-popup>
  </div>
</template>


<script>
import Swal from "sweetalert2";
import { mapActions, mapGetters } from "vuex";
import AddKeyword from "../../components/layouts/modal/language/keyword"
export default {
  data() {
    return {
      list:[],
      keyword:"",
      id_item:"",
      popupActivo:false,
      languageStatic:[]
    };
  },
  components: {AddKeyword},
  computed: {
    filteredKeywords() {
      const query = (this.keyword || "").trim().toLowerCase();
      if (!query) {
        return this.languageStatic;
      }
      return this.languageStatic.filter((item) => {
        const key = ((item.info && item.info.languageKey) || "").toLowerCase();
        const fallback = ((item.info && item.info.languageDefaultValue) || "").toLowerCase();
        const values = Object.values(item.lang || {}).join(" ").toLowerCase();
        return key.indexOf(query) !== -1 || fallback.indexOf(query) !== -1 || values.indexOf(query) !== -1;
      });
    }
  },
  watch: {},
  methods: {
    ...mapActions(['loadings','listLanguage','getListLanguageStatic','saveLanguageStaticByLang']),
    closePop(event) {
      this.getListLanguageStatics();
      this.popupActivo = event;
    },
    isLongValue(value) {
      const text = value || "";
      return text.length > 80 || text.indexOf("<") !== -1;
    },
    normalizeLanguageStatic(rows) {
      return (rows || []).map((item) => {
        const lang = item.lang && typeof item.lang === "object" ? item.lang : {};
        this.list.forEach((language) => {
          if (lang[language.code] === undefined || lang[language.code] === null) {
            this.$set(lang, language.code, "");
          }
        });
        return {
          info: item.info || {},
          lang: lang
        };
      });
    },
    listLanguages() {
      this.loadings(true);
      this.listLanguage({})
        .then(response => {
          this.loadings(false);
          this.list = response.data || [];
          if (this.languageStatic.length) {
            this.languageStatic = this.normalizeLanguageStatic(this.languageStatic);
          }
        })
        .catch(err => {
          this.loadings(false);
          this.list = err.data || [];
        });
    },
    getListLanguageStatics(){
      this.loadings(true);
      this.getListLanguageStatic()
        .then(response => {
          this.loadings(false);
          this.languageStatic = this.normalizeLanguageStatic(response.data);
        })
        .catch(err => {
          this.loadings(false);
        });
    },
    editLanguageStaticByLang() {
        this.loadings(true);
        this.saveLanguageStaticByLang(JSON.stringify(this.languageStatic)).then((response) => {
            this.loadings(false);
            if (response.success) {
              this.$success('Lưu từ khóa thành công');
                this.getListLanguageStatics();
            }
        }).catch((err) => {
            this.loadings(false);
        });
    },

  },
  mounted() {
    this.listLanguages();
    this.getListLanguageStatics();
  }
};
</script>
