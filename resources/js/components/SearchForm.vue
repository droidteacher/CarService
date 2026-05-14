<script setup lang="ts">

import axios from "axios";
import { useForm } from 'vee-validate';
import { ref } from 'vue';
import SummaryRow from "./SummaryRow.vue";
import { Summary } from "@/model/Summary";


const errorMessage = ref("Missing search criteria");
const searchResult = ref<Summary>();
const { values, defineField } = useForm();

const [userName, userNameAttrs] = defineField('userName');
const [documentId, documentIdAttrs] = defineField('documentId');

const validate = () => {

    const noUserName = ('userName' in values) == false || values['userName'].length == 0
    const noDocumentId = ('documentId' in values) == false || values['documentId'].length == 0
    const noInput = noUserName && noDocumentId
    const bothFilled = ('userName' in values) && ('documentId' in values) && (values['userName'].length > 0 && values['documentId'].length > 0)
    const userNameShort = noDocumentId && !noUserName && values['userName'].length < 3
    const documentIdShort = noUserName && !noDocumentId && values['documentId'].length < 3
    const documentIdRegexp = !documentIdShort && /[_%$+:.!]/.test(values['documentId'])

    // console.log("-------------------")
    // console.log("noUserName: ", noUserName)
    // console.log("noDocumentId: ", noDocumentId)
    // console.log("noInput: ", noInput)

    if (noInput) {
        errorMessage.value = "Missing search criteria";
    } else if (bothFilled) {
        errorMessage.value = "Either name or document ID must be empty";
    } else if (userNameShort) {
        errorMessage.value = "User name: Please enter 3 characters at least"
    } else if (documentIdShort) {
        errorMessage.value = "Document ID: Please enter 3 characters at least"
    } else if (documentIdRegexp) {
        errorMessage.value = "Document ID: must contain alphanumeric characters"
    } else {
        errorMessage.value = "";
    }

}

const search = () => {

    let uri = "";

    if ('userName' in values && values['userName'].length > 0) {
        uri = "/api/searchbyname/" + values['userName']
    } else if (('documentId' in values) && values['documentId'].length > 0) {
        uri = "/api/searchbyidcard/" + values['documentId']
    }

    axios.get(uri)
        .then(response => {
            console.log("Client's data fetched: ", response)

            if ('error' in response.data) {
                errorMessage.value = response.data['error']
            } else if('client' in response.data) {
                searchResult.value = new Summary(
                    response.data['client']['id'],
                    response.data['client']['name'],
                    response.data['client']['idcard'],
                    response.data['services'],
                    response.data['cars'],
                )
            } else {
                errorMessage.value = "Client can not be identified"
            }
        })
        .catch(error => console.log("Naaa!", error))
}

</script>

<template>
    <div class="flex flex-row  items-center content-around">

        <label class="w-48" for="userInput1">User name:</label>
        <input class="mx-4" id="userInput1" v-model="userName" v-bind="userNameAttrs" type="text" v-on:keyup="validate()" />
        <label class="w-64" for="userInput2">Document ID:</label>
        <input class="mx-4" id="userInput2" v-model="documentId" v-bind="documentIdAttrs" type="text" v-on:keyup="validate()" />
        <button class="btn mx-4" v-if="errorMessage.length == 0" @click="search()">Search</button>
    </div>
    <div>
        <p>{{ errorMessage }}</p>
    </div>

    <SummaryRow
        :name="searchResult?.getClientName()"
        :id="searchResult?.getClientId()"
        :doc-id="searchResult?.getClientDocumentId()"
        :cars="searchResult?.getCars()"
        :services="searchResult?.getServices()"
        />

</template>

<style>
label {
    padding-right: 4px;

}

p {
    color: red;
    font-size: medium;
}

.formContainer {
    background-color: yellow;
    padding: 12px;
}
</style>
