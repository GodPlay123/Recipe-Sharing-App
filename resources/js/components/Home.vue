<template>
    <div>
        <v-card elevation="5" style="margin: 1%; padding: 2%;height: 650px;background-color: #ECECEC;">
            <!-- FOR SEARCH AND ADD -->
            <v-row> 
                <v-col cols="3">
                    <v-text-field v-model="SearchRecipe" class="ma-2" dense  append-inner-icon="mdi-magnify" density="compact" label="Search" variant="solo" hide-details single-line />
                </v-col>
                <v-col cols="2">
                    <input type="checkbox" value="favorite" class="mt-5" v-model="favoriteFilter"><span style="font-size: 15 px;"><v-icon color="yellow" size="x-small" class="mt-n3">mdi-star</v-icon>FAVORITE's </span>
                </v-col>
                <v-spacer/>
                    <v-btn @click="AddEdit('ADD','')" class="ma-5" style="background-color: #A03A13;color: #ECECEC;"><v-icon color="#ECECEC">mdi-plus</v-icon> ADD MENU</v-btn>
            </v-row>

            <!-- DISPLAY THE RECIPE -->
            <div style="height: 495PX;">
                <v-row>
                    <v-col cols="6" v-for="recipe in FilterRecipe" :key="recipe.id">
                        <v-card elevation="5" style="width: 100%; height: 230px; padding: 5px;">
                            <v-card-title>  
                                <v-row>
                                    <v-col cols="6">
                                        <h1> 
                                            <v-icon @click="toggleFavorite(recipe.id)" :color="isFavorite(recipe.id) ? 'yellow' : 'grey'" size="small" class="mb-2"> mdi-star</v-icon>
                                            {{ recipe.title }} RECIPES 
                                        </h1>   
                                        <hr :style="{ border: isFavorite(recipe.id) ? '1px solid yellow' : '1px solid black', marginBottom: '10px' }">
                                        <span style="font-size:smaller;"> INGREDIENTS :</span>
                                            <span v-for="(ingredient, i) in recipe.ingredients ? JSON.parse(recipe.ingredients) : []" :key="i" style="font-size: 14px;">
                                                <br v-if="i % 4 === 0 "><v-icon color="black" size="x-small">mdi-circle-small</v-icon>{{ ingredient }}
                                            </span>
                                    </v-col>

                                    <v-col cols="6" :style="{backgroundColor: isFavorite(recipe.id) ? 'yellow' : '#7FFFD4',height: '230px'}">
                                        <v-card style="height: 205px; width: 100%;">
                                            <v-card-title>
                                                    <v-icon size="x-small" @click="AddUpdate(recipe.id)" :color="isFavorite(recipe.id) ? 'yellow' : '#7FFFD4'" style="float: right;" >mdi-close-box</v-icon>
                                            </v-card-title>
                                            <v-card-text style="height: 100px;">
                                                <span>INSTRUCTIONS : </span>
                                                <v-row>
                                                    <v-col cols="12" v-for="(instruction, i) in recipe.instructions ? JSON.parse(recipe.instructions) : []" :key="i" :style="{ marginTop : i !== 0 ? '-25px' : '10px',}">
                                                        {{ (i + 1) + '. ' + instruction }} 
                                                    </v-col>
                                                </v-row>
                                            </v-card-text>
                                            <v-card-actions>
                                                <v-spacer/>
                                                    <v-btn :style="{backgroundColor: isFavorite(recipe.id) ? 'yellow' : '#7FFFD4'}" class="mt-6" size="small" @click="AddEdit('EDIT',recipe)"><v-icon color="black" size="small">mdi-pencil</v-icon> EDIT </v-btn>
                                            </v-card-actions>
                                        </v-card>

                                    </v-col>
                                </v-row>
                            </v-card-title>
                        </v-card>
                    </v-col>
                </v-row>
            </div>

            <!-- DIALOG FOR ADD AND EDIT -->
            <v-dialog v-model="updateAdd" persistent style="width: 650px; max-height: 90%; overflow-y: auto; margin-top: 100px">
                <v-card-title style="background-color: whitesmoke;">
                    <v-row>
                        <v-col cols="11">
                        <h6>{{ UserTitle }} RECIPE</h6>
                        </v-col>
                        <v-col cols="1">
                            <v-icon @click="CloseAddUpdateDialog" size="small">mdi-close-box</v-icon>
                        </v-col>
                    </v-row>
                </v-card-title>

                <v-card-text style="background-color: white;">
                    <div style="margin-top: 5px;">
                        <v-row>
                            <v-col cols="12 ">
                                <v-text-field v-model="RecipeDetails.title" dense single-line ariant="solo" density="compact" outlined placeholder="Menu" variant="plain" />
                            </v-col>

                            <v-col cols="6" style="border-right: 1px solid black;">
                                <v-icon @click="AddIngredients('INGRE')" size="small">mdi-plus-box</v-icon> ADD INGREDIENTS
                                    <div v-for="(ingredients, i) in ListIngredients" :key="i" class="mt-2">
                                        <input v-model="ListIngredients[i]" style="width: 90%; height: 20px; padding: 5px;" outlined placeholder="Ingredients" />
                                        <v-icon size="x-small" @click="DeleteIngredients(i,'INGRE')">mdi-close</v-icon>
                                    </div>
                            </v-col>

                            <v-col cols="6">
                                <v-icon @click="AddIngredients('INST')" size="small">mdi-plus-box</v-icon> ADD INSTRUCTION
                                    <div v-for="(instruction, i) in ListInstructions" :key="i" class="mt-2">
                                        <input v-model="ListInstructions[i]" style="width: 90%; height: 20px; padding: 5px;" outlined placeholder="Instruction" />
                                        <v-icon size="x-small" @click="DeleteIngredients(i,'INST')">mdi-close</v-icon>      
                                    </div>
                            </v-col>        
                        </v-row>
                    </div>
                </v-card-text>

                <v-card-actions style="background-color: white;">
                <v-spacer/>
                    <v-btn color="success" variant="flat" size="small" @click="AddUpdate()">SUBMIT</v-btn>
                </v-card-actions>
            </v-dialog>

            <!-- PAGINATION -->
            <v-pagination v-model="currentPage" small :length="totalPages" :total-visible="4" class="mt-3 " style="float: right;height: 15px;"></v-pagination>

            <!-- LOADING AND ERROR ALERT -->
                <Loading :loading=loading />
                <v-alert v-if="error" type="error">{{ error }}</v-alert>
        </v-card>
    </div>
</template>
<script>
import {ref, onMounted, watch, computed  } from 'vue';
import Loading from './Loading.vue';
import axios from 'axios';


export default {

    components: {
        Loading
    },

    setup(){

        // DATA ASYNC STATE

        const loading = ref(false)
        const error = ref(null)

        // for race-condition safe search
        let searchRequestId = 0

        // for optimistic rollback
        let previousRecipes = []

        // for request cancellation
        let searchController = null

        // FOR THE FUNCTION ADD/UPDATE

        const asyncRequest = async (fn) => {
            loading.value = true
            error.value = null

            // simulate frontend delay
            await new Promise(r => setTimeout(r, Math.random() * 900 + 300))

            try {
                return await fn()
            } catch (e) {
                error.value = 'Something went wrong'
                throw e
            } finally {
                loading.value = false
            }
        }

       // DATA
        
        const SearchRecipe = ref('');
        const RecipesData = ref([]);

        const updateAdd = ref(false);
        const UserTitle = ref(null);

        const RecipeDetails = ref([]);
        const favorites = ref([]);
        const favoriteFilter = ref(false)

        // PAGINATION 
        const itemsPerPage = 4;
        const currentPage = ref(1);
        const totalPages = computed(() => Math.ceil(RecipesData.value.length / itemsPerPage));

        // FUNCTION METHOD

        const isFavorite = (recipeId) => favorites.value.includes(recipeId)

        const toggleFavorite = (recipeId) => {
            if (favorites.value.includes(recipeId)) {
                favorites.value = favorites.value.filter(id => id !== recipeId)
            } else {
                favorites.value.push(recipeId)
            }

            localStorage.setItem('favorites', JSON.stringify(favorites.value))
        }

        // EDIT AND ADD IN THE DIALOG
        const AddEdit = (mode,data) => {
            updateAdd.value = true
            UserTitle.value = mode
            if(mode === 'ADD'){

                RecipeDetails.value = {
                    title : '',
                    ingredients : '',
                    instructions : ''
                }

            }else if(mode === 'EDIT'){
                ListIngredients.value = JSON.parse(data.ingredients); 
                ListInstructions.value = JSON.parse(data.instructions)

                RecipeDetails.value = {
                    id : data.id,
                    title : data.title,
                    ingredients : data.ingredients,
                    instructions : data.instructions
                }
                //TESTING
            }
        }

        // ADD/UPDATE

        const AddUpdate = async (data) => {

            previousRecipes = [...RecipesData.value]

            // OPTIMISTIC UI
            if (UserTitle.value === 'ADD') {
                RecipesData.value.unshift({
                    ...RecipeDetails.value,
                    id: Date.now(),
                    created_at: new Date().toISOString()
                })
            }

            NewRecipeDetails.value = {
                id : RecipeDetails.value.id,
                title : RecipeDetails.value.title,
                ingredients : JSON.stringify(ListIngredients.value),
                instructions : JSON.stringify(ListInstructions.value)
            }

            try {
                if (UserTitle.value === 'ADD') {
                    await asyncRequest(() =>
                        axios.post('http://localhost:8000/api/recipes', NewRecipeDetails.value)//RecipeDetails
                    )
                }
                else if (UserTitle.value === 'EDIT') {
                    await asyncRequest(() =>
                        axios.put('http://localhost:8000/api/recipes/update', NewRecipeDetails.value)//RecipeDetails
                    )
                }
                else {
                    await asyncRequest(() =>
                        axios.put(`http://localhost:8000/api/recipes/delete?RecipeId=${data}`)
                    )
                }
                loading.value = true
                CloseAddUpdateDialog()
                fetchRecipes()
                loading.value = false
            } catch (e) {
                // ROLLBACK
                RecipesData.value = previousRecipes
                alert('Action failed. Rolled back.')
            }
        }

        // CLOSE THE DIALOG
        const CloseAddUpdateDialog = () => {
            updateAdd.value = false
            UserTitle.value = null
            RecipeDetails.value = {
                title : '',
                ingredients : '',
                instructions : ''
            }
            ListInstructions.value = []
            ListIngredients.value = []
        }

        // GETTING THE DATA
        const fetchRecipes = async () => {
            try {
                const res = await asyncRequest(() =>
                    axios.get('http://localhost:8000/api/recipes')
                )
                RecipesData.value = res.data
            } catch (e) {
                console.error(e)
            }
        }

        // GET THE DATA BEFORE UI
        onMounted(() => {
            fetchRecipes()

            // WILL FAVORITE SAVED EVEN REFRESH
            const saved = localStorage.getItem('favorites')

            if (saved) {
                favorites.value = JSON.parse(saved)
            }
        })

        // MANIPULATED DATA OF THE RECIPES
        const FilterRecipe = computed(() => {
            const FilteredRecipes = RecipesData.value.filter(recipedata => {

                if(!SearchRecipe.value && !favoriteFilter.value){

                    return recipedata   

                }else if(favoriteFilter.value){

                    return favorites.value.includes(recipedata.id)

                }
                else{
                    const search = SearchRecipe.value.toLocaleLowerCase()

                    let ingredients = []

                    try {
                        ingredients = Array.isArray(recipedata.ingredients) ? recipedata.ingredients : JSON.parse(recipedata.ingredients)
                    } catch (error) {
                        ingredients = []
                    }
                    return ingredients.some(ingredient => 
                        ingredient.toLowerCase().includes(search)
                    )
                }
            })

            const start = (currentPage.value - 1) * itemsPerPage;
            const end = start + itemsPerPage;

            return FilteredRecipes.slice(start, end);

        })

        // TO KEEP UPDATE WHEN THERES CHANGES IN SearchRecipe
        watch(SearchRecipe, async (val) => {
            
            const requestId = ++searchRequestId
                if (searchController) {
                    searchController.abort()
                }

                searchController = new AbortController()

                try {
                    const res = await axios.get(
                        `http://localhost:8000/api/recipes?search=${val}`,
                        { signal: searchController.signal }
                    )

                    if (requestId !== searchRequestId){ 
                        return RecipesData.value = res.data
                    }

                } catch (e) {
                    if (e.name !== 'CanceledError') {
                        console.error(e)
                    }
                }
        })

        // FOR ADDING INGREDIENTS/INSTRUCTIONS
        const ListIngredients = ref([]);
        const ListInstructions = ref([]);
        const NewRecipeDetails = ref([]);

        // DELETE THE INSERTED INPUT FOR INGREDIENTS AND INSTRUCTION
        const DeleteIngredients = (index,mode) => {
            if(mode === 'INGRE') {
                ListIngredients.value.splice(index, 1);
            }else if(mode === 'INST'){
                ListInstructions.value.splice(index, 1);
            }
        }

        // ADD INSERTED INPUT FOR INGREDIENTS AND INSTRUCTION
        const AddIngredients = (mode) => {
            if(mode === 'INGRE') {
                ListIngredients.value.push('')
            }else if(mode === 'INST'){
                ListInstructions.value.push('')
            }
        }

        return {
            SearchRecipe, RecipesData, UserTitle, updateAdd, RecipeDetails, FilterRecipe, ListInstructions, ListIngredients,NewRecipeDetails,favoriteFilter,
            currentPage, totalPages,
            loading, error,
            fetchRecipes, AddEdit, AddUpdate, CloseAddUpdateDialog, isFavorite, toggleFavorite, DeleteIngredients,AddIngredients }

    }
}
</script>

<style scoped>

</style>