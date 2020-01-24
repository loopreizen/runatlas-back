<template>
<div class="app-dashboard-search-bar-container">
    <input class="app-dashboard-search" type="search" placeholder="Search" v-model="query">
    <i class="app-dashboard-search-icon fa fa-search"></i>

    <div class="app-dashboard-search-results">
        <ul v-if="results.length > 0 && query" class="menu vertical">
            <li v-for="result in results.slice(0,10)" :key="result.id">
                <a :href="result.url">
                    <div v-text="result.title"></div>
                    <small class="app-dashboard-search-hint" v-text="result.type"></small>
                </a>
            </li>
        </ul>
    </div>
</div>
</template>

<script>
    export default {
      data(){
        return {
          query: null,
          results: []
        };
      },
      watch: {
        query(after, before){
          this.search();
        }
      },
      methods: {
        search(){
          axios.get('/bhr/search', { params: {query: this.query} })
          .then(response => this.results = response.data)
          .catch(error => []);
        }
      }
    }  
</script>