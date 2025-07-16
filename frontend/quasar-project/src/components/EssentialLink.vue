<template>
  <q-item
    clickable
    :tag="isExternal ? 'a' : 'div'"
    :target="isExternal ? '_blank' : undefined"
    :href="isExternal ? props.link : undefined"
    @click="handleClick"
  >
    <q-item-section
      v-if="props.icon"
      avatar
    >
      <q-icon :name="props.icon" />
    </q-item-section>

    <q-item-section>
      <q-item-label>{{ props.title }}</q-item-label>
      <q-item-label caption>{{ props.caption }}</q-item-label>
    </q-item-section>
  </q-item>
</template>

<script setup>
import { computed } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()

const props = defineProps({
  title: {
    type: String,
    required: true
  },

  caption: {
    type: String,
    default: ''
  },

  link: {
    type: String,
    default: '#'
  },

  icon: {
    type: String,
    default: ''
  }
})

const isExternal = computed(() => {
  return props.link.startsWith('http://') || props.link.startsWith('https://')
})

const handleClick = () => {
  if (!isExternal.value) {
    router.push(props.link)
  }
}
</script>
