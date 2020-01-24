<template>
    <section class="hero-section-search">
        <div class="auto cell">
            <div class="input-group search-group">
                <span class="input-icon">
                  <svg xmlns="http://www.w3.org/2000/svg" class="gi" fill="currentColor" stroke="none" width="20" height="20" viewBox="0 0 23.5 23.5">
                    <g id="Layer_2" data-name="Layer 2">
                      <g id="glyphicons-basic">
                        <path d="M23.2,20.4l-6.6-6.6A8.7,8.7,0,0,0,18,9a9,9,0,1,0-9,9,8.7,8.7,0,0,0,4.8-1.4l6.6,6.6a1,1,0,0,0,1.4,0l1.4-1.4A1,1,0,0,0,23.2,20.4ZM9,15a6,6,0,1,1,6-6A6,6,0,0,1,9,15Z"/>
                      </g>
                    </g>
                  </svg>
                </span>
                <input class="input-group-field" type="text" id="search" :placeholder="action">
                <button class="button warning" type="submit">{{action}}</button>
            </div>
            <div class="search-container">
                <div class="home-search-results" id="home-search-results">
                    <ul v-if="results.length > 0 && query" class="menu vertical">
                        <li v-for="result in results.slice(0,10)" :key="result.id">
                            <a :href="result.url">
                                <div v-text="result.title"></div>
                                <small class="app-dashboard-search-hint" v-text="result.type"></small>
                            </a>
                        </li>
                    </ul>
                  <ul class="no-bullet">
                    <li>
                        <h5>Bagan Temple Marathon <em class="subheader">Bagan, Myanmar</em></h5>
                    </li>
                    <li>
                        <h5>Bagan Temple Half Marathon <em class="subheader">Bagan, Myanmar</em></h5>
                    </li>
                    <li>
                        <h5>Bagan Temple 10K <em class="subheader">Bagan, Myanmar</em></h5>
                    </li>
                  </ul>
                </div>
            </div>
        </div>
    </section>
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
          axios.get('/search', { params: {q: this.query} })
          .then(response => this.results = response.data)
          .catch(error => []);
        }
      },
      props: {
        action: String,
      }
    }
</script>