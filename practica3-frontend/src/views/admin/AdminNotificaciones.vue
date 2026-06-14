<template>
  <div class="admin-notifications">
    <TransitionGroup name="toast">
      <div v-for="p in pedidosNuevos" :key="p.id" class="toast toast-pedido">
        🛒 Nuevo pedido #{{ p.id }} de {{ p.cliente }} — ${{ p.total }}
      </div>
    </TransitionGroup>

    <div v-for="a in alertasStock" :key="a.producto_id" class="alerta-stock">
      ⚠️ Stock bajo: {{ a.nombre }} ({{ a.stock_actual }} unidades)
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'

const pedidosNuevos = ref([])
const alertasStock = ref([])
let echoInstance = null 

onMounted(async () => {
  const token = localStorage.getItem('token')
  
  if (!token) {
    console.warn("No se encontró token, omitiendo conexión a Reverb.")
    return
  }

  const { default: echo } = await import('@/plugins/echo')
  echoInstance = echo

  echoInstance.private('admin-panel')
    .listen('NuevoPedidoRecibido', (e) => {
      pedidosNuevos.value.unshift(e)
      setTimeout(() => {
        const index = pedidosNuevos.value.findIndex(p => p.id === e.id)
        if (index !== -1) pedidosNuevos.value.splice(index, 1)
      }, 10000)
    })
    .listen('StockBajoAlerta', (e) => {
      alertasStock.value.unshift(e)
    })
})

onUnmounted(() => {
  if (echoInstance) {
    echoInstance.leave('admin-panel')
  }
})
</script>

<style scoped>
.admin-notifications { position: fixed; top: 20px; right: 20px; z-index: 1000; }
.toast { padding: 15px; margin-bottom: 10px; border-radius: 5px; background: #007bff; color: white; }
.alerta-stock { padding: 15px; background: #ffc107; color: #856404; border-radius: 5px; margin-bottom: 10px; }
.toast-enter-active, .toast-leave-active { transition: all 0.5s ease; }
.toast-enter-from, .toast-leave-to { opacity: 0; transform: translateX(30px); }
</style>