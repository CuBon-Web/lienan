<template>
  <div>
    <h3 class="page-title">Quản lý "Tại sao chọn chúng tôi"</h3>
    <div class="row">
      <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">
            <div
              class="row"
              v-for="(item, key) in objData"
              :key="'why-' + key"
              style="margin-bottom: 8px"
            >
              <div class="col-md-12 mb-2 d-flex align-items-center justify-content-between">
                <strong>Mục #{{ key + 1 }}</strong>
                <label
                  v-if="key !== 0"
                  style="cursor: pointer; margin: 0"
                  title="Xóa mục"
                  @click="removeItem(key)"
                >
                  <vs-icon icon="clear"></vs-icon>
                </label>
              </div>

              <div class="col-md-3">
                <div class="form-group">
                  <label>Ảnh minh họa</label>
                  <image-upload
                    type="avatar"
                    v-model="item.image"
                    :title="'tai-sao-chon-' + (key + 1)"
                  ></image-upload>
                </div>
              </div>

              <div class="col-md-9">
                <div class="form-group">
                  <label>Tiêu đề <span class="text-danger">*</span></label>
                  <vs-input
                    type="text"
                    v-model="item.title[0].content"
                    size="default"
                    placeholder="VD: Hàng đúng xuất xứ"
                    class="w-100"
                  />
                  <multilingual-fields
                    v-model="item.title"
                    :languages="lang"
                    field-type="input"
                  />
                </div>
                <div class="form-group">
                  <label>Mô tả ngắn</label>
                  <vs-input
                    type="text"
                    v-model="item.description[0].content"
                    size="default"
                    placeholder="VD: Phân phối ủy quyền Hyundai Everdigm, Epiroc, Techking..."
                    class="w-100"
                  />
                  <multilingual-fields
                    v-model="item.description"
                    :languages="lang"
                    field-type="input"
                  />
                </div>
                <div class="form-group">
                  <label>Link (tùy chọn)</label>
                  <vs-input
                    type="text"
                    v-model="item.link"
                    size="default"
                    placeholder="https://... hoặc /duong-dan"
                    class="w-100"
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
  image: "",
  link: "",
  status: "1",
});

export default {
  name: "whyChoose",
  data() {
    return {
      lang: [],
      objData: [defaultItem()],
    };
  },
  methods: {
    ...mapActions(["saveWhyChoose", "listWhyChoose", "listLanguage", "loadings"]),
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
      this.saveWhyChoose({ data: this.objData })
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
      this.listWhyChoose()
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
