<template>
    <div class="history-event-editor">
        <input type="hidden" name="records" v-model="recordsJson">
        <div class="history-event-editor__top">
            <div class="row">
                <div class="col">
                    <div class="input-container input-container--vertical">
                        <label class="input-container__label">Дата начала события</label>
                        <div class="input-container__inner">
                            <div class="input-container__element-outer">
                                <Datepicker name="date" v-model="event.date"></Datepicker>
                                <div class="input-container__description">(если событие привязано ко времени, например это подборка выпусков новостей по теме)</div>
                            </div>
                            <span class="input-container__message"></span>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="input-container input-container--vertical">
                        <label class="input-container__label">Дата конца события</label>
                        <div class="input-container__inner">
                            <div class="input-container__element-outer">
                                <Datepicker name="date_end" can_be_now="true" v-model="event.date_end"></Datepicker>
                                <div class="input-container__description">(если событие привязано ко времени и длится больше 1 дня)</div>
                            </div>
                            <span class="input-container__message"></span>
                        </div>
                    </div>
                </div>
            </div>
            <input-container checkbox label="Произвольный порядок">
                <input type="checkbox" name="" v-model="event.unsorted">
                <div class="input-container--checkbox__element"></div>
            </input-container>
            <input type="hidden" name="unsorted" :value="event.unsorted ? 1 : 0">
        </div>

        <draggable v-model="blocks"  #item="{element, index}"  itemKey="id" class="history-event-editor__blocks">
            <div class="form__content history-event-editor__block">
                <div class="input-container input-container--vertical">
                    <label class="input-container__label">Описание блока записей</label>
                    <div class="input-container__inner">
                        <tiptap-editor v-model="element.description" />
                    </div>
                </div>
                <div class="history-event-editor__records-picker">
                    <records-list-picker :key="element.id" :record-descriptions="!event.unsorted" :thumbs="event.unsorted" v-model="element.records" />
                </div>
                <a @click="blocks.splice(index, 1)" class="button history-event-editor__delete-block">
                    <i class="fa fa-trash"></i>
                    Удалить блок
                </a>
            </div>
        </draggable>

        <div class="history-event-editor__add-block" @click="addBlock()">
            <a class="button button--light">
                <i class="fa fa-plus"></i>
                Добавить еще блок записей
            </a>
        </div>
    </div>
</template>
<style lang="scss">
    .history-event-editor {
        width: 100%;
        &__blocks {
            margin: 2em 0 1em;
            display: flex;
            flex-direction: column;
            gap: 1em;
        }
        &__block {
            background: var(--bg-darker);
            box-shadow: var(--element-box-shadow);
            padding: 1.25em;
            border-radius: var(--border-radius-standard);
            box-sizing: border-box;
            align-items: stretch;
        }

        &__delete-block {
            margin-right: auto;
        }
    }
</style>
<script lang="ts" setup>
import {computed, ref} from "vue";
import draggable from 'vuedraggable';
import Datepicker from './Datepicker.vue';
import InputContainer from "@/components/InputContainer.vue";

const props = defineProps<{data: Models.HistoryEvent | null}>();
const event = ref(props.data ?? {date: '', date_end: '', unsorted: false});

const recordsJson = computed(() => {
    let data = JSON.parse(JSON.stringify(blocks.value));
    data.forEach(block => {
        block.records = block.records.map(record => {
            return {id: record.id, description: record.block_description};
        });
    });
    return JSON.stringify(data);
});

const setRecords = (block: Models.HistoryEventBlock, records: Models.Record[]) => {
    console.log(block, records);
    block.records = records;
}

const addBlock = () => {
    blocks.value.push({
        description: '',
        records: []
    });
}


const blocks = ref(props.data?.blocks ?? [
    {
        description: '',
        records: []
    }
]);

</script>
