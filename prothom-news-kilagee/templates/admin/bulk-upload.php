<?php
/**
 * Bulk Upload Admin Template
 */
if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap">
    <h1>Bulk Upload</h1>
    
    <div class="postbox">
        <h3 class="hndle">CSV Upload</h3>
        <div class="inside">
            <form method="post" enctype="multipart/form-data">
                <?php wp_nonce_field('upload_csv'); ?>
                
                <table class="form-table">
                    <tr>
                        <th><label for="csv_file">CSV File</label></th>
                        <td>
                            <input type="file" name="csv_file" id="csv_file" accept=".csv" required />
                            <p class="description">Upload a CSV file with news posts.</p>
                        </td>
                    </tr>
                </table>
                
                <p class="submit">
                    <input type="submit" name="upload_csv" class="button-primary" value="Upload CSV" />
                </p>
            </form>
        </div>
    </div>

    <div class="postbox">
        <h3 class="hndle">CSV Format</h3>
        <div class="inside">
            <p>Your CSV file should have the following columns:</p>
            <code>title,content,category,status,featured_image,tags,location</code>
            
            <h4>Example:</h4>
            <textarea readonly style="width: 100%; height: 100px;">title,content,category,status,featured_image,tags,location
"Breaking News Title","Full article content here...","politics","published","image.jpg","urgent,election","Washington DC"
"Sports Update","Sports news content...","sports","published","sports.jpg","football,championship","New York"</textarea>
        </div>
    </div>
</div>
