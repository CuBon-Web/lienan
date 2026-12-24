<template>
  <div class="multilingual-extra" v-if="extraItems.length">
    <button
      type="button"
      class="multilingual-extra__toggle"
      @click="expanded = !expanded"
    >
      {{ expanded ? "Ẩn bản dịch" : "Bản dịch" }}
    </button>
    <div class="dropLanguage" v-if="expanded">
      <div
        class="form-group"
        v-for="item in extraItems"
        :key="item.lang_code"
      >
        <label>{{ languageLabel(item.lang_code) }}</label>
        <vs-input
          v-if="fieldType === 'input'"
          class="w-100"
          v-model="item.content"
        />
        <vs-textarea
          v-else-if="fieldType === 'textarea'"
          v-model="item.content"
        />
        <TinyMce
          v-else
          v-model="item.content"
        />
      </div>
    </div>
  </div>
</template>

<script>
import TinyMce from "./tinymce";

export default {
  name: "multilingual-fields",
  components: { TinyMce },
  props: {
    value: {
      type: Array,
      default: () => [],
    },
    languages: {
      type: Array,
      default: () => [],
    },
    fieldType: {
      type: String,
      default: "input",
    },
  },
  data() {
    return {
      expanded: false,
    };
  },
  computed: {
    extraItems() {
      return Array.isArray(this.value) ? this.value.slice(1) : [];
    },
  },
  methods: {
    languageLabel(code) {
      const found = (this.languages || []).find((item) => item.code === code);
      return found && found.name ? found.name : code;
    },
  },
};
</script>
