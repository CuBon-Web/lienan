<template>
  <div>
    <h3 class="page-title">Điểm nổi bật (Giới thiệu)</h3>
    <div class="row">
      <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">
            <div
              class="row"
              v-for="(item, key) in objData"
              :key="'highlight-' + key"
              style="margin-bottom: 8px"
            >
              <div class="col-md-12 mb-2 d-flex align-items-center justify-content-between">
                <strong>Mục #{{ key + 1 }}</strong>
                <label
                  v-if="objData.length > 1"
                  style="cursor: pointer; margin: 0"
                  title="Xóa mục"
                  @click="removeItem(key)"
                >
                  <vs-icon icon="clear"></vs-icon>
                </label>
              </div>

              <div class="col-md-12">
                <div class="form-group">
                  <label>Tiêu đề <span class="text-danger">*</span></label>
                  <vs-input
                    type="text"
                    v-model="item.title[0].content"
                    size="default"
                    placeholder="VD: Phụ tùng máy khoan thủy lực"
                    class="w-100"
                  />
                  <multilingual-fields
                    v-model="item.title"
                    :languages="lang"
                    field-type="input"
                  />
                </div>
                <div class="form-group">
                  <label>Mô tả</label>
                  <vs-textarea
                    v-model="item.description[0].content"
                    rows="3"
                    placeholder="VD: Phụ tùng máy khoan Epiroc, Sandvik, Junjin."
                  />
                  <multilingual-fields
                    v-model="item.description"
                    :languages="lang"
                    field-type="textarea"
                  />
                </div>
                <div class="form-group">
                  <label>Trạng thái</label>
                  <vs-select v-model="item.status">
                    <vs-select-item value="1" text="Hiện" />
                    <vs-select-item value="0" text="Ẩn" />
                  </vs-select>
                </div>
              </div>

              <hr style="border: 0.5px solid #04040426; width: 100%; margin: 16px 0" />
            </div>

            <vs-button color="primary" @click="saveItems">Lưu</vs-button>
            <vs-button color="success" @click="addItem">Thêm mục</vs-button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { mapActions } from "vuex";
import { alignLangEntries } from "../../utils/multilingual";

const emptyLangEntries = () => [{ lang_code: "vi", content: "" }];
const defaultItem = () => ({
  title: emptyLangEntries(),
  description: emptyLangEntries(),
  status: "1",
});

export default {
  name: "aboutHighlight",
  data() {
    return {
      lang: [],
      objData: [defaultItem()],
    };
  },
  methods: {
    ...mapActions(["saveAboutHighlight", "listAboutHighlight", "listLanguage", "loadings"]),
    normalizeItem(item) {
      return {
        ...defaultItem(),
        ...item,
        title: alignLangEntries(item.title, this.lang),
        description: alignLangEntries(item.description, this.lang),
        status: String(item.status ?? 1),
      };
    },
    syncLangFields() {
      this.objData = this.objData.map((item) => this.normalizeItem(item));
    },
    listLang() {
      return this.listLanguage()
        .then((response) => {
          this.lang = response.data || [];
          this.syncLangFields();
        })
        .catch(() => {});
    },
    titleText(item) {
      const entries = Array.isArray(item.title) ? item.title : [];
      return String((entries[0] && entries[0].content) || "").trim();
    },
    saveItems() {
      const invalid = this.objData.findIndex((it) => !this.titleText(it));
      if (invalid !== -1) {
        this.$error(`Mục #${invalid + 1}: Tiêu đề không được để trống.`);
        return;
      }
      this.loadings(true);
      this.saveAboutHighlight({ data: this.objData })
        .then(() => {
          this.loadings(false);
          this.$success("Lưu thành công");
          this.loadItems();
        })
        .catch(() => {
          this.loadings(false);
          this.$error("Lưu thất bại");
        });
    },

    addItem() {
      this.objData.push(this.normalizeItem(defaultItem()));
    },

    removeItem(i) {
      this.objData.splice(i, 1);
    },

    loadItems() {
      this.loadings(true);
      this.listAboutHighlight()
        .then((response) => {
          this.loadings(false);
          const rows = response.data || [];
          this.objData = rows.length
            ? rows.map((row) => this.normalizeItem(row))
            : [this.normalizeItem(defaultItem())];
        })
        .catch(() => {
          this.loadings(false);
        });
    },
  },
  mounted() {
    this.listLang().then(() => {
      this.loadItems();
    });
  },
};
</script>
