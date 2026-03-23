<template>
  <div>
    <input
      ref="fileInput"
      type="file"
      :accept="inputAcceptTypes"
      :multiple="multiple"
      style="display: none"
      @change="handleFileChange"
    />
    <div @click.prevent="triggerUpload">
      <slot />
    </div>
    <div v-if="uploading" class="text-sm text-gray-500 mt-1">
      Uploading... {{ uploadProgress }}%
    </div>
  </div>
</template>

<script>
export default {
  props: {
    publicKey: {
      type: String,
      default: '',
    },
    multiple: {
      type: Boolean,
      default: false,
    },
    imagesOnly: {
      type: Boolean,
      default: false,
    },
    inputAcceptTypes: {
      type: String,
      default: '*/*',
    },
    multipleMax: {
      type: Number,
      default: 10,
    },
  },

  emits: ['success', 'error'],

  data() {
    return {
      uploading: false,
      uploadProgress: 0,
    };
  },

  methods: {
    triggerUpload() {
      this.$refs.fileInput.click();
    },

    async handleFileChange(event) {
      const files = Array.from(event.target.files);
      if (!files.length) return;

      this.uploading = true;
      this.uploadProgress = 0;

      try {
        if (this.multiple) {
          for (const file of files) {
            await this.uploadFile(file);
          }
        } else {
          await this.uploadFile(files[0]);
        }
      } catch (err) {
        this.$emit('error', err);
      } finally {
        this.uploading = false;
        this.uploadProgress = 0;
        // reset input so same file can be uploaded again
        this.$refs.fileInput.value = '';
      }
    },

    async uploadFile(file) {
      const formData = new FormData();
      formData.append('file', file);

      // get CSRF token from meta tag
      const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

      const response = await fetch('/upload', {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': token,
          'Accept': 'application/json',
        },
        body: formData,
      });

      if (!response.ok) {
        const error = await response.json();
        throw new Error(error.message || 'Upload failed');
      }

      const data = await response.json();

      // emit same structure that UploadCare used to emit
      this.$emit('success', {
        uuid: data.uuid,
        name: data.name,
        originalUrl: data.originalUrl,
        cdnUrl: data.cdnUrl,
        mimeType: data.mimeType,
        size: data.size,
      });

      this.uploadProgress = 100;
    },
  },
};
</script>
